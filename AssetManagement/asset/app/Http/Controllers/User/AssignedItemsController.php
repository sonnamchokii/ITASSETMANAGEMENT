<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Accessory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // For Str::limit if used in view

class AssignedItemsController extends Controller
{
    /**
     * Display a listing of assets and accessories assigned to the authenticated user.
     */
    public function index()
    {
        $user = Auth::user();

        // Fetch assets assigned to the user
        // Changed orderBy to latest('checked_out_at')
        $assignedAssets = Asset::where('user_id', $user->id)
                                ->where('status', 'Assigned')
                                ->with('model') // Eager load the asset model
                                ->latest('checked_out_at')
                                ->get();

        // Fetch accessories assigned to the user
        // Changed orderBy to latest('checked_out_at')
        $assignedAccessories = Accessory::where('user_id', $user->id)
                                        ->where('status', 'Assigned')
                                        ->with('model') // Eager load the accessory model
                                        ->latest('checked_out_at')
                                        ->get();

        // Combine assets and accessories for display in one list
        // Note: The 'assignedItems' view will need to handle both Asset and Accessory objects
        $assignedItems = $assignedAssets->concat($assignedAccessories)->sortByDesc('checked_out_at');

        return view('user.assigned_items.index', compact('assignedItems'));
    }
}