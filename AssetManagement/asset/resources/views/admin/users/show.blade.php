@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">User Details: {{ $user->name }}</h1>
        <div class="space-x-3">
            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">
                ← Back to Manage Users
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-md">
                Edit User
            </a>
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700"
                        onclick="return confirm('Are you sure you want to delete this user? All assigned items will be unassigned, and pending requests will be cancelled.')">
                    Delete User
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col items-center mb-6">
            @if($user->profile_photo_url)
                <img class="h-32 w-32 rounded-full object-cover mb-4 border border-gray-300" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}'s photo">
            @else
                {{-- Placeholder for no photo, uses first two initials --}}
                <div class="h-32 w-32 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xl font-bold uppercase mb-4 border border-gray-300">
                    {{ substr($user->name, 0, 2) }}
                </div>
            @endif
            <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
            <p class="text-gray-600">{{ $user->email }}</p>
        </div>

        <hr class="my-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                <p class="mt-1 text-sm text-gray-900">{{ $user->phone_number ?? '—' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Department</label>
                <p class="mt-1 text-sm text-gray-900">{{ $user->department ?? '—' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Role</label>
                <p class="mt-1">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Account Status</label>
                <p class="mt-1">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Total Assigned Items</label>
                <p class="mt-1 text-sm text-gray-900">{{ $assignedAssetsCount + $assignedAccessoriesCount }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Pending Requests</label>
                <p class="mt-1 text-sm text-gray-900">{{ $pendingRequestsCount }}</p>
            </div>
        </div>

        <h3 class="text-xl font-semibold text-gray-800 mt-8 mb-4">Assigned Assets</h3>
        @if($user->assets->isEmpty())
            <p class="text-sm text-gray-600">No assets currently assigned to this user.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Asset Tag</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Model</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned On</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($user->assets as $asset)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><a href="{{ route('admin.assets.show', $asset) }}" class="text-blue-600 hover:underline">{{ $asset->asset_tag }}</a></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $asset->model->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $asset->checked_out_at?->format('Y-m-d') ?? 'N/A' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <h3 class="text-xl font-semibold text-gray-800 mt-8 mb-4">Assigned Accessories</h3>
        @if($user->accessories->isEmpty())
            <p class="text-sm text-gray-600">No accessories currently assigned to this user.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Model</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned On</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($user->accessories as $accessory)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><a href="{{ route('admin.accessories.show', $accessory) }}" class="text-purple-600 hover:underline">{{ $accessory->name }}</a></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $accessory->model->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $accessory->checked_out_at?->format('Y-m-d') ?? 'N/A' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection