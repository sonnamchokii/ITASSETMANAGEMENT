<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Accessory;
use App\Models\Request as AssetRequest; // Alias the Request model
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UserHistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Changed orderBy to latest()
        $userRequests = AssetRequest::where('user_id', $user->id)
                                    ->with('assetModel')
                                    ->latest()
                                    ->get();

        // Changed orderBy to latest('checked_out_at')
        $assignedAssets = Asset::where('user_id', $user->id)
                                ->with('model')
                                ->latest('checked_out_at')
                                ->get();

        // Changed orderBy to latest()
        $assignedAccessories = Accessory::where('user_id', $user->id)
                                        ->latest()
                                        ->get();

        return view('user.history.index', compact('userRequests', 'assignedAssets', 'assignedAccessories'));
    }
}