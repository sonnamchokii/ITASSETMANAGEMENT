<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Request as AssetRequest; // Use alias for your Request model
use App\Models\Asset;
use App\Models\Accessory; // CORRECTED: Namespace separator '\' instead of '->'
use App\Models\AssetModel; // CORRECTED: Namespace separator '\' instead of '->'
use Illuminate\Validation\Rule; // CORRECTED: Namespace separator '\' instead of '->'
use Illuminate\Support\Facades\DB;

class RequestController extends Controller // CORRECTED: Class name should be RequestController
{
    /**
     * Display a listing of asset requests.
     */
    public function index()
    {
        // Eager load relationships, including fulfilled assets and accessories
        $requests = AssetRequest::with('user', 'assetModel', 'fulfilledAsset', 'assignedAccessory')
                                ->orderBy('created_at', 'desc')
                                ->paginate(10);

        return view('admin.requests.index', compact('requests'));
    }

    /**
     * Display the specified asset request.
     */
    public function show(AssetRequest $request)
    {
        // Eager load relationships
        $request->load('user', 'assetModel', 'asset', 'fulfilledAsset', 'assignedAccessory');
        return view('admin.requests.show', compact('request'));
    }

    /**
     * Show the form for approving an asset or accessory request.
     * This form will allow the admin to select a specific physical asset/accessory to assign.
     */
    public function approveForm(AssetRequest $request)
    {
        if ($request->status !== 'Pending') {
            return redirect()->route('admin.requests.index')
                             ->with('error', 'Only pending requests can be approved.');
        }

        $request->load('user', 'assetModel', 'asset', 'assignedAccessory'); // Load all relevant relationships

        $availableItems = collect(); // Initialize an empty collection for available items
        $itemTypeToAssign = null;    // Will be 'asset' or 'accessory'
        $specificRequestedItemId = null; // To pre-select if a specific item was requested

        // Determine the type of item to fulfill and fetch available items
        if ($request->type === 'Specific') {
            if ($request->asset_id) { // Specific Asset Request
                $itemTypeToAssign = 'asset';
                $specificRequestedItemId = $request->asset_id;
                // If assetModel is related (which it should be for specific asset_id too)
                $modelId = $request->assetModel ? $request->assetModel->id : null;
                $availableItems = Asset::where('model_id', $modelId)
                                        ->where('status', 'Available')
                                        ->whereNull('user_id')
                                        ->orderBy('asset_tag')
                                        ->get();
            } elseif ($request->assigned_accessory_id) { // Specific Accessory Request
                $itemTypeToAssign = 'accessory';
                $specificRequestedItemId = $request->assigned_accessory_id;
                // If assetModel is related
                $modelId = $request->assetModel ? $request->assetModel->id : null;
                $availableItems = Accessory::where('model_id', $modelId)
                                            ->where('status', 'Available')
                                            ->whereNull('user_id')
                                            ->orderBy('name')
                                            ->get();
            }
        } elseif ($request->type === 'General') {
            if ($request->asset_model_id) { // General Request for a specific MODEL (Asset or Accessory)
                $assetModel = $request->assetModel;
                if ($assetModel && $assetModel->isAccessoryModel()) {
                    $itemTypeToAssign = 'accessory';
                    $availableItems = Accessory::where('model_id', $assetModel->id)
                                                ->where('status', 'Available')
                                                ->whereNull('user_id')
                                                ->orderBy('name')
                                                ->get();
                } else {
                    $itemTypeToAssign = 'asset';
                    $availableItems = Asset::where('model_id', $assetModel->id)
                                            ->where('status', 'Available')
                                            ->whereNull('user_id')
                                            ->orderBy('asset_tag')
                                            ->get();
                }
            } else { // Free-text General Request (asset_model_id is null)
                // Use the new `requested_item_category_type` to determine if it's an asset or accessory
                if ($request->requested_item_category_type === 'accessory') {
                    $itemTypeToAssign = 'accessory';
                    $availableItems = Accessory::where('status', 'Available')
                                                ->whereNull('user_id')
                                                ->orderBy('name')
                                                ->get();
                } else { // Default to asset if not explicitly accessory, or if requested_item_category_type is null/empty
                    $itemTypeToAssign = 'asset';
                    $availableItems = Asset::where('status', 'Available')
                                            ->whereNull('user_id')
                                            ->orderBy('asset_tag')
                                            ->get();
                }
            }
        }

        // If there are no items to assign for any reason, redirect back with error.
        if (is_null($itemTypeToAssign)) {
            return redirect()->route('admin.requests.show', $request)
                             ->with('error', 'Could not determine item type for fulfillment or no such request type.');
        }

        // Final check for specific requests if the exact item exists and is available
        // This part needs to happen if availableItems could be empty,
        // and for specific requests we want to ensure the exact item is considered.
        if ($request->type === 'Specific' && $specificRequestedItemId) {
            $originalItem = ($itemTypeToAssign === 'asset') ? Asset::find($specificRequestedItemId) : Accessory::find($specificRequestedItemId);
            if (!$originalItem || $originalItem->status !== 'Available' || !is_null($originalItem->user_id)) {
                 return redirect()->route('admin.requests.show', $request)
                                 ->with('error', "The specifically requested {$itemTypeToAssign} is no longer available for assignment.");
            }
            // Ensure the specific item is in the available list if it's not already
            if (!$availableItems->contains('id', $specificRequestedItemId)) {
                $availableItems->prepend($originalItem); // Add it to the top if not already there
            }
        }


        return view('admin.requests.approve-form', compact('request', 'availableItems', 'itemTypeToAssign', 'specificRequestedItemId'));
    }

    /**
     * Handle the approval and checkout of an asset or accessory request.
     */
    public function approve(Request $formRequest, AssetRequest $request)
    {
        if ($request->status !== 'Pending') {
            return redirect()->route('admin.requests.index')
                             ->with('error', 'This request is no longer pending and cannot be approved.');
        }

        // Determine expected item type for validation based on request properties
        $expectedItemType = null;
        if ($request->type === 'Specific') {
            $expectedItemType = $request->asset_id ? 'asset' : 'accessory';
        } elseif ($request->type === 'General' && $request->asset_model_id) {
            $expectedItemType = $request->assetModel->isAccessoryModel() ? 'accessory' : 'asset';
        } else { // Free-text General Request - use requested_item_category_type
            $expectedItemType = $request->requested_item_category_type ?? 'asset'; // Default to asset if not set
        }

        $modelClass = ($expectedItemType === 'asset') ? Asset::class : Accessory::class;
        $table = (new $modelClass())->getTable(); // Get table name for validation

        $validated = $formRequest->validate([
            'assignable_item_id' => [
                'required',
                "exists:{$table},id",
                function ($attribute, $value, $fail) use ($request, $modelClass, $expectedItemType) {
                    $selectedItem = $modelClass::find($value);

                    if (!$selectedItem) {
                        $fail("The selected {$expectedItemType} does not exist.");
                    }
                    if ($selectedItem->status !== 'Available' || !is_null($selectedItem->user_id)) {
                        $fail("The selected {$expectedItemType} is not available for assignment.");
                    }

                    // For Specific requests: ensure the assigned item is the one specifically requested
                    if ($request->type === 'Specific') {
                        if ($expectedItemType === 'asset' && $request->asset_id != $selectedItem->id) {
                            $fail("For a specific asset request, you must assign the requested asset (ID: {$request->asset_id}).");
                        } elseif ($expectedItemType === 'accessory' && $request->assigned_accessory_id != $selectedItem->id) {
                             $fail("For a specific accessory request, you must assign the requested accessory (ID: {$request->assigned_accessory_id}).");
                        }
                    }

                    // For General requests (model-based): ensure the assigned item matches the requested model
                    if ($request->type === 'General' && $request->asset_model_id && $selectedItem->model_id !== $request->asset_model_id) {
                        $fail("The selected {$expectedItemType}'s model does not match the requested item model.");
                    }
                    // For General requests (free-text): no model_id check, any available item of the correct category is fine.
                },
            ],
            'checked_out_at' => 'required|date|before_or_equal:today',
            'expected_checkin_date' => 'nullable|date|after_or_equal:checked_out_at',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $itemToAssign = $modelClass::find($validated['assignable_item_id']);

        if (!$itemToAssign || $itemToAssign->status !== 'Available' || !is_null($itemToAssign->user_id)) {
            return redirect()->route('admin.requests.show', $request)
                             ->with('error', "The selected item became unavailable during processing. Please try again.");
        }

        DB::transaction(function () use ($request, $itemToAssign, $validated, $expectedItemType) {
            $requestData = [
                'status' => 'Fulfilled',
                'admin_notes' => $validated['admin_notes'],
                'processed_at' => now(),
            ];

            if ($expectedItemType === 'accessory') {
                $requestData['assigned_accessory_id'] = $itemToAssign->id;
                $requestData['fulfilled_asset_id'] = null; // Clear asset link if it's an accessory
            } else { // 'asset'
                $requestData['fulfilled_asset_id'] = $itemToAssign->id;
                $requestData['assigned_accessory_id'] = null; // Clear accessory link if it's an asset
            }

            $request->update($requestData);

            $itemToAssign->update([
                'user_id' => $request->user_id,
                'status' => 'Assigned',
                'checked_out_at' => $validated['checked_out_at'],
                'expected_checkin_date' => $validated['expected_checkin_date'],
            ]);
        });

        return redirect()->route('admin.requests.index')
                         ->with('success', ucfirst($expectedItemType) . " request fulfilled and item assigned successfully.");
    }

    /**
     * Show the form for rejecting an asset request.
     */
    public function rejectForm(AssetRequest $request)
    {
        if ($request->status !== 'Pending') {
            return redirect()->route('admin.requests.index')
                             ->with('error', 'Only pending requests can be rejected.');
        }
        $request->load('user', 'assetModel', 'asset', 'assignedAccessory'); // Load relationships for view
        return view('admin.requests.reject-form', compact('request'));
    }

    /**
     * Handle the rejection of an asset request.
     */
    public function reject(Request $formRequest, AssetRequest $request)
    {
        $validated = $formRequest->validate([
            'admin_notes' => 'required|string|min:20|max:500',
        ]);

        if ($request->status !== 'Pending') {
            return redirect()->route('admin.requests.index')
                             ->with('error', 'This request is no longer pending and cannot be rejected.');
        }

        $request->update([
            'status' => 'Denied',
            'admin_notes' => $validated['admin_notes'],
            'processed_at' => now(),
        ]);

        return redirect()->route('admin.requests.index')
                         ->with('success', 'Request rejected successfully.');
    }
}