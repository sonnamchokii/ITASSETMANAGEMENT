<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\AssetModel;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;

class AssetController extends Controller
{
    public function index()
    {
        // Added ->latest() to sort by created_at descending (newest first)
        $assets = Asset::with(['model', 'assignedTo'])
                        ->latest()
                        ->paginate(20);
                        
        return view('admin.assets.index', compact('assets'));
    }

    public function create()
    {
        $models = AssetModel::all();
        $users = User::all();
        return view('admin.assets.create', compact('models', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_tag' => 'required|string|max:255|unique:assets,asset_tag',
            'serial' => 'required|string|max:255|unique:assets,serial',
            'model_id' => 'required|exists:asset_models,id',
            'purchase_date' => 'nullable|date',
            'purchase_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
            'checked_out_at' => 'nullable|date|before_or_equal:today',
            'expected_checkin_date' => 'nullable|date|after_or_equal:checked_out_at',
        ]);

        $status = 'Available';
        if (!empty($validated['user_id'])) {
            $status = 'Assigned';
            if (empty($validated['checked_out_at'])) {
                $validated['checked_out_at'] = now();
            }
        } else {
            $validated['checked_out_at'] = null;
            $validated['expected_checkin_date'] = null;
        }

        Asset::create(array_merge($validated, ['status' => $status]));

        return redirect()->route('admin.assets.index')->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset)
    {
        $asset->load('model', 'assignedTo');
        return view('admin.assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $models = AssetModel::all();
        $users = User::all();
        return view('admin.assets.edit', compact('asset', 'models', 'users'));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'asset_tag' => 'required|string|max:255|unique:assets,asset_tag,' . $asset->id,
            'serial' => 'required|string|max:255|unique:assets,serial,' . $asset->id,
            'model_id' => 'required|exists:asset_models,id',
            'purchase_date' => 'nullable|date',
            'purchase_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $asset->update($validated);

        return redirect()->route('admin.assets.index')->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('admin.assets.index')->with('success', 'Asset deleted successfully.');
    }

    // --- Checkout/Checkin Methods ---

    public function showCheckoutForm(Asset $asset)
    {
        if ($asset->status !== 'Available') {
            return redirect()->route('admin.assets.index')->with('error', 'Asset is not available for checkout.');
        }
        $users = User::all();
        return view('admin.assets.checkout-form', compact('asset', 'users'));
    }

    public function checkout(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'checked_out_at' => 'required|date|before_or_equal:today',
            'expected_checkin_date' => 'nullable|date|after_or_equal:checked_out_at',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $asset) {
            $asset->update([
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
                'itemable_type' => Asset::class,
                'itemable_id' => $asset->id,
                'target_user_id' => $validated['user_id'],
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()->route('admin.assets.index')->with('success', 'Asset checked out successfully.');
    }

    public function showCheckinForm(Asset $asset)
    {
        if ($asset->status !== 'Assigned') {
            return redirect()->route('admin.assets.index')->with('error', 'Asset is not assigned.');
        }
        return view('admin.assets.checkin-form', compact('asset'));
    }

    public function checkin(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);

        $previousUser = $asset->user_id;

        DB::transaction(function () use ($validated, $asset, $previousUser) {
            $asset->update([
                'user_id' => null,
                'status' => 'Available',
                'checked_out_at' => null,
                'expected_checkin_date' => null,
                'notes' => $validated['notes'],
            ]);

            // LOG ACTIVITY
            Activity::create([
                'user_id' => auth()->id(),
                'action_type' => 'checkin',
                'itemable_type' => Asset::class,
                'itemable_id' => $asset->id,
                'target_user_id' => $previousUser,
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()->route('admin.assets.index')->with('success', 'Asset checked in successfully.');
    }
}