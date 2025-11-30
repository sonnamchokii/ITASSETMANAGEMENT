<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Accessory;
use App\Models\AssetModel;
use App\Models\Request as AssetRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; 

class RequestController extends Controller
{
    /**
     * Display a listing of the user's asset and accessory requests.
     */
    public function index()
    {
        // Changed orderBy to latest()
        $userRequests = AssetRequest::where('user_id', Auth::id())
                                    ->with('assetModel', 'asset', 'fulfilledAsset', 'assignedAccessory')
                                    ->latest()
                                    ->paginate(10);

        return view('user.requests.index', compact('userRequests'));
    }

    /**
     * Show the page for users to browse available physical assets.
     */
    public function browseAssetsForRequest()
    {
        // For Assets (Laptops, etc), we keep the category filter to ensure
        // we don't accidentally show small accessories in the main asset list.
        // Changed orderBy('asset_tag') to latest()
        $assets = Asset::with('model')
                        ->whereHas('model', function ($query) {
                            $query->where('is_requestable', true)
                                  ->where(function ($subQueryModel) {
                                      // Exclude typical accessory categories from the Asset list
                                      $accessoryCategories = ['Peripheral', 'Accessory', 'Keyboard', 'Mouse', 'Other'];
                                      $subQueryModel->whereNotIn('category', $accessoryCategories)
                                                    ->orWhereNull('category');
                                  });
                        })
                        ->latest()
                        ->get();

        return view('user.requests.asset_list', compact('assets'));
    }

    /**
     * Show the form for creating a new general asset request.
     */
    public function createGeneralRequestForm()
    {
        return view('user.requests.create-general');
    }

    /**
     * Store a general user request for an asset MODEL.
     */
    public function storeGeneral(Request $request)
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
            'requested_item_category_type' => 'asset',
            'needed_by_date' => $validated['needed_by_date'],
            'justification' => $validated['justification'],
            'status' => 'Pending',
            'type' => 'General',
        ]);

        return redirect()->route('user.requests.index')
            ->with('success', 'Asset request submitted successfully and is awaiting admin approval.');
    }

    /**
     * Handle the submission for a request of a specific, tagged asset.
     */
    public function storeSpecific(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'needed_by_date' => 'nullable|date|after_or_equal:today',
            'justification' => 'required|string|min:20|max:500',
        ]);

        $asset = Asset::find($validated['asset_id']);

        if (!$asset || $asset->status !== 'Available' || !is_null($asset->user_id)) {
            return redirect()->route('user.requests.browse_assets')->with('error', 'The selected asset is no longer available or valid for request.');
        }
        
        // Ensure model allows requests
        if ($asset->model && !$asset->model->is_requestable) {
             return redirect()->route('user.requests.browse_assets')->with('error', 'The selected asset model is not requestable.');
        }

        AssetRequest::create([
            'user_id' => Auth::id(),
            'asset_id' => $asset->id,
            'asset_model_id' => $asset->model_id,
            'requested_item_category_type' => 'asset',
            'needed_by_date' => $validated['needed_by_date'],
            'justification' => $validated['justification'],
            'status' => 'Pending',
            'type' => 'Specific',
        ]);

        return redirect()->route('user.requests.index')->with('success', 'Specific asset request submitted successfully! Awaiting approval.');
    }

    /**
     * Show the page for users to browse available physical accessories.
     * UPDATED: Relaxed filtering to show all items in the accessories table.
     */
    public function browseAccessoriesForRequest()
    {
        // We fetch accessories. 
        // 1. If they have a model, checks if that model is requestable.
        // 2. If they DO NOT have a model (model_id is null), we still show them (assuming generic items are requestable).
        
        // Changed orderBy('name') to latest()
        $accessories = Accessory::with('model')
                                ->where(function($query) {
                                    // Case A: Has a model, ensure model is requestable
                                    $query->whereHas('model', function ($q) {
                                        $q->where('is_requestable', true);
                                    })
                                    // Case B: Does not have a model linked (Admin didn't assign one)
                                    // We include these so they don't disappear from the dashboard
                                    ->orWhereNull('model_id');
                                })
                                ->latest()
                                ->get();

        return view('user.requests.accessory_list', compact('accessories'));
    }

    /**
     * Cancel a pending asset or accessory request.
     */
    public function cancel(AssetRequest $requestToCancel)
    {
        if ($requestToCancel->user_id !== Auth::id() || $requestToCancel->status !== 'Pending') {
            return redirect()->route('user.requests.index')
                ->with('error', 'You can only cancel your own pending requests.');
        }

        $requestToCancel->update(['status' => 'Cancelled']);

        return redirect()->route('user.requests.index')
            ->with('success', 'Request cancelled successfully.');
    }
}