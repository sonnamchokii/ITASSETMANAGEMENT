<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Asset;
use App\Models\Accessory;
use App\Models\Request as AssetRequest;
use App\Models\Activity; // Imported

class DashboardController extends Controller
{
    public function index()
    {
        $assetsCount = Asset::count();
        $accessoriesCount = Accessory::count();
        $usersCount = User::count();
        $pendingRequestsCount = AssetRequest::where('status', 'Pending')->count();

        // FETCH REAL ACTIVITIES FROM DB (Latest 10)
        $recentActivities = Activity::with(['user', 'targetUser', 'itemable'])
                                    ->latest()
                                    ->take(10)
                                    ->get();

        return view('admin.dashboard', compact(
            'assetsCount',
            'accessoriesCount',
            'usersCount',
            'pendingRequestsCount',
            'recentActivities'
        ));
    }
}