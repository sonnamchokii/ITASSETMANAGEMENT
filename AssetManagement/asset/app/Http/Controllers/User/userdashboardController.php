<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Accessory; // CORRECTED: Changed App->Models to App\Models
use App\Models\Request as AssetRequest; // CORRECTED: Changed App->Models to App\Models
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Total Assets (All assets in the system)
        $totalAssetsCount = Asset::count();

        // 2. Total Accessories (All accessories in the system)
        $totalAccessoriesCount = Accessory::count();

        // 3. Assigned Items (Assets + Accessories assigned to the current user)
        $userAssignedAssetsCount = Asset::where('user_id', $user->id)
                                        ->where('status', 'Assigned')
                                        ->count();
        $userAssignedAccessoriesCount = Accessory::where('user_id', $user->id)
                                                ->where('status', 'Assigned')
                                                ->count();
        $assignedItemsCount = $userAssignedAssetsCount + $userAssignedAccessoriesCount;

        // 4. Pending Requests (Requests made by the current user that are 'Pending')
        $pendingRequestsCount = AssetRequest::where('user_id', $user->id)
                                            ->where('status', 'Pending')
                                            ->count();

        return view('user.dashboard.index', compact(
            'totalAssetsCount',
            'totalAccessoriesCount',
            'assignedItemsCount',
            'pendingRequestsCount'
        ));
    }
}