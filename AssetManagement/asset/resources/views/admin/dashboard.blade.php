@extends('layouts.app')

@section('content')

    <style>
        .stat-card {
            background-color: #FFFFFF;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            border: 1px solid #E5E7EB;
            transition-property: all;
            transition-duration: 200ms;
            transition-timing-function: ease-in-out;
            cursor: pointer;
        }
        .stat-card:hover {
            background-color: #ebc0fcff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="stat-card">
            <p class="text-gray-500 text-sm font-medium">Assets</p>
            <h3 class="text-3xl font-bold text-purple-600 mt-2">{{ $assetsCount }}</h3>
            <a href="{{ route('admin.assets.index') }}" class="inline-flex items-center text-purple-600 font-medium mt-4 text-sm hover:underline">View all →</a>
        </div>
        <div class="stat-card">
            <p class="text-gray-500 text-sm font-medium">Accessories</p>
            <h3 class="text-3xl font-bold text-purple-600 mt-2">{{ $accessoriesCount }}</h3>
            <a href="{{ route('admin.accessories.index') }}" class="inline-flex items-center text-purple-600 font-medium mt-4 text-sm hover:underline">View all →</a>
        </div>
        <div class="stat-card">
            <p class="text-gray-500 text-sm font-medium">Users</p>
            <h3 class="text-3xl font-bold text-purple-600 mt-2">{{ $usersCount }}</h3>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-purple-600 font-medium mt-4 text-sm hover:underline">View all →</a>
        </div>
        <div class="stat-card">
            <p class="text-gray-500 text-sm font-medium">Pending Requests</p>
            <h3 class="text-3xl font-bold text-purple-600 mt-2">{{ $pendingRequestsCount }}</h3>
            <a href="{{ route('admin.requests.index') }}" class="inline-flex items-center text-purple-600 font-medium mt-4 text-sm hover:underline">Review requests →</a>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Activities</h2>
        @if ($recentActivities->isNotEmpty())
            <ul class="divide-y divide-gray-200">
                @foreach($recentActivities as $activity)
                    <li class="py-3 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium text-gray-900">
                                {{ ucfirst($activity->action_type) }} 
                                <span class="text-purple-600 font-semibold">
                                    {{-- Handle Polymorphic Names --}}
                                    @if($activity->itemable_type === 'App\Models\Asset')
                                        {{ $activity->itemable->asset_tag ?? 'Unknown Asset' }}
                                    @elseif($activity->itemable_type === 'App\Models\Accessory')
                                        {{ $activity->itemable->name ?? 'Unknown Accessory' }}
                                    @else
                                        Item
                                    @endif
                                </span>
                                {{ $activity->action_type === 'checkout' ? 'to' : 'from' }}
                                <span class="font-bold">{{ $activity->targetUser->name ?? 'Unknown User' }}</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                By {{ $activity->user->name ?? 'System' }} • {{ $activity->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <span class="text-xs text-gray-500">{{ $activity->created_at->format('M d, Y') }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500 text-sm py-4">No recent activities found.</p>
        @endif
    </div>
@endsection