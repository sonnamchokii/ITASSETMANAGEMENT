<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accessory;
use App\Models\AssetModel;
use App\Models\User;
use App\Models\Activity; // Added
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AccessoryController extends Controller
{
    public function index()
    {
        // Changed orderBy('name') to latest() so newest accessories appear first
        $accessories = Accessory::with(['model', 'assignedTo'])
                                ->latest()
                                ->paginate(20);
        return view('admin.accessories.index', compact('accessories'));
    }

    public function create()
    {
        $models = AssetModel::where('is_requestable', true)->get()->filter(function($model) {
            return $model->isAccessoryModel();
        })->sortBy('name');
        $users = User::orderBy('name')->get();
        return view('admin.accessories.create', compact('models', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tag' => 'required|string|max:255|unique:accessories,tag',
            'serial' => 'required|string|max:255|unique:accessories,serial',
            'model_id' => 'nullable|exists:asset_models,id',
            'purchase_date' => 'nullable|date',
            'purchase_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'required|string',
            'checked_out_at' => 'nullable|date|before_or_equal:today',
            'expected_checkin_date' => 'nullable|date|after_or_equal:checked_out_at',
        ]);

        if (!empty($validated['user_id'])) {
            $validated['status'] = 'Assigned';
            if (empty($validated['checked_out_at'])) $validated['checked_out_at'] = now();
        } else {
            $validated['status'] = 'Available';
            $validated['user_id'] = null;
            $validated['checked_out_at'] = null;
            $validated['expected_checkin_date'] = null;
        }

        Accessory::create($validated);
        return redirect()->route('admin.accessories.index')->with('success', 'Accessory created successfully.');
    }

    public function show(Accessory $accessory)
    {
        $accessory->load('model', 'assignedTo');
        return view('admin.accessories.show', compact('accessory'));
    }

    public function edit(Accessory $accessory)
    {
        $models = AssetModel::get()->filter(function($model) { return $model->isAccessoryModel(); })->sortBy('name');
        $users = User::orderBy('name')->get();
        return view('admin.accessories.edit', compact('accessory', 'models', 'users'));
    }

    public function update(Request $request, Accessory $accessory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tag' => ['required', 'string', 'max:255', Rule::unique('accessories')->ignore($accessory->id)],
            'serial' => ['required', 'string', 'max:255', Rule::unique('accessories')->ignore($accessory->id)],
            'model_id' => 'nullable|exists:asset_models,id',
            'purchase_date' => 'nullable|date',
            'purchase_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'required|string',
            'checked_out_at' => 'nullable|date|before_or_equal:today',
            'expected_checkin_date' => 'nullable|date|after_or_equal:checked_out_at',
        ]);

        $oldUserId = $accessory->user_id;
        $newUserId = $validated['user_id'];

        if (empty($newUserId)) {
            $validated['status'] = 'Available';
            $validated['checked_out_at'] = null;
            $validated['expected_checkin_date'] = null;
        } else {
            $validated['status'] = 'Assigned';
            if (empty($validated['checked_out_at']) && is_null($oldUserId)) {
                 $validated['checked_out_at'] = now();
            }
        }

        $accessory->update($validated);
        return redirect()->route('admin.accessories.index')->with('success', 'Accessory updated successfully.');
    }

    public function destroy(Accessory $accessory)
    {
        $accessory->delete();
        return redirect()->route('admin.accessories.index')->with('success', 'Accessory deleted successfully.');
    }

    // --- Checkout/Checkin Methods ---

    public function showCheckoutForm(Accessory $accessory)
    {
        if ($accessory->status !== 'Available') return redirect()->route('admin.accessories.index')->with('error', 'Not available.');
        $users = User::orderBy('name')->get();
        return view('admin.accessories.checkout-form', compact('accessory', 'users'));
    }

    public function checkout(Request $request, Accessory $accessory)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'checked_out_at' => 'required|date|before_or_equal:today',
            'expected_checkin_date' => 'nullable|date|after_or_equal:checked_out_at',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $accessory) {
            $accessory->update([
                'user_id' => $validated['user_id'],
                'status' => 'Assigned',
                'checked_out_at' => $validated['checked_out_at'],
                'expected_checkin_date' => $validated['expected_checkin_date'],
                'notes' => $validated['notes'],
            ]);

            // LOG ACTIVITY
            Activity::create([
                'user_id' => auth()->id(),
                'action_type' => 'checkout',
                'itemable_type' => Accessory::class,
                'itemable_id' => $accessory->id,
                'target_user_id' => $validated['user_id'],
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()->route('admin.accessories.index')->with('success', 'Accessory checked out successfully.');
    }

    public function showCheckinForm(Accessory $accessory)
    {
        if (!in_array($accessory->status, ['Assigned', 'In Repair'])) return redirect()->route('admin.accessories.index')->with('error', 'Cannot check in.');
        return view('admin.accessories.checkin-form', compact('accessory'));
    }

    public function checkin(Request $request, Accessory $accessory)
    {
        $validated = $request->validate([
            'status' => 'required|in:Available,In Repair,Lost',
            'notes' => 'nullable|string',
        ]);

        $previousUser = $accessory->user_id;

        DB::transaction(function () use ($validated, $accessory, $previousUser) {
            $accessory->update([
                'user_id' => null,
                'status' => $validated['status'],
                'checked_out_at' => null,
                'expected_checkin_date' => null,
                'notes' => $validated['notes'],
            ]);

            // LOG ACTIVITY
            Activity::create([
                'user_id' => auth()->id(),
                'action_type' => 'checkin',
                'itemable_type' => Accessory::class,
                'itemable_id' => $accessory->id,
                'target_user_id' => $previousUser,
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()->route('admin.accessories.index')->with('success', 'Accessory checked in successfully.');
    }
}