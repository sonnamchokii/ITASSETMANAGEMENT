<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetModel;
use App\Models\Accessory;
use App\Models\Request as AssetRequest;
use Illuminate\Support\Facades\Auth;

class AccessoryRequestController extends Controller
{
    /**
     * Show the form for creating a new general accessory request.
     */
    public function create()
    {
        return view('user.accessories_requests.create');
    }

    /**
     * Store a newly created general accessory request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'requested_item_description' => 'required|string|min:10|max:500',
            'needed_by_date' => 'required|date|after_or_equal:today',
            'justification' => 'required|string|min:20',
        ]);

        AssetRequest::create([
            'user_id' => Auth::id(),
            'asset_model_id' => null,
            'requested_item_description' => $validated['requested_item_description'],
            'requested_item_category_type' => 'accessory',
            'needed_by_date' => $validated['needed_by_date'],
            'justification' => $validated['justification'],
            'status' => 'Pending',
            'type' => 'General',
        ]);

        return redirect()->route('user.requests.index')
            ->with('success', 'Accessory request submitted successfully and is awaiting admin approval.');
    }

    /**
     * Handle the submission for a request of a specific, physical accessory.
     */
    public function storeSpecificAccessory(Request $request)
    {
        $validated = $request->validate([
            'accessory_id' => 'required|exists:accessories,id',
            'needed_by_date' => 'nullable|date|after_or_equal:today',
            'justification' => 'required|string|min:20|max:500',
        ]);

        $accessory = Accessory::find($validated['accessory_id']);

        // Check availability
        if (!$accessory || $accessory->status !== 'Available' || !is_null($accessory->user_id)) {
            return redirect()->route('user.requests.browse_accessories')->with('error', 'The selected accessory is no longer available.');
        }

        // Check requestability IF a model is assigned
        if ($accessory->model && !$accessory->model->is_requestable) {
             return redirect()->route('user.requests.browse_accessories')->with('error', 'This accessory model is not marked as requestable.');
        }

        AssetRequest::create([
            'user_id' => Auth::id(),
            'assigned_accessory_id' => $accessory->id,
            'asset_model_id' => $accessory->model_id, // Can be null
            'requested_item_category_type' => 'accessory',
            'needed_by_date' => $validated['needed_by_date'],
            'justification' => $validated['justification'],
            'status' => 'Pending',
            'type' => 'Specific',
        ]);

        return redirect()->route('user.requests.index')->with('success', 'Specific accessory request submitted successfully! Awaiting approval.');
    }
}