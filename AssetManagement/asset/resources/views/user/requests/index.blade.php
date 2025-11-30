{{-- resources/views/user/requests/index.blade.php --}}
@extends('layouts.user')

@section('header_title', 'My Asset & Accessory Requests')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">My Asset & Accessory Requests</h1>

        <div class="flex space-x-2">
            {{-- Button to browse specific assets --}}
            <a href="{{ route('user.requests.browse_assets') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-150">
                + Request Specific Asset
            </a>
            {{-- Button to request a general asset type --}}
            <a href="{{ route('user.requests.create_general') }}" class="bg-blue-400 text-white px-4 py-2 rounded-md hover:bg-blue-500 transition duration-150">
                + Request General Asset
            </a>
            {{-- Button to browse specific accessories --}}
            <a href="{{ route('user.requests.browse_accessories') }}" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition duration-150">
                + Request Specific Accessory
            </a>
            {{-- Button to request a general accessory type --}}
            <a href="{{ route('user.requests.accessory_create_general') }}" class="bg-purple-400 text-white px-4 py-2 rounded-md hover:bg-purple-500 transition duration-150">
                + Request General Accessory
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested Item</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Request Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Needed By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested On</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fulfilled With</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($userRequests as $request)
                <tr>
                    {{-- Display Requested Item --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if ($request->type === 'Specific' && $request->asset)
                            <span class="font-semibold text-blue-800">Asset:</span> {{ $request->asset->asset_tag }} ({{ $request->assetModel->name ?? 'N/A' }})
                        @elseif ($request->type === 'Specific' && $request->assignedAccessory)
                            <span class="font-semibold text-purple-800">Accessory:</span> {{ $request->assignedAccessory->name }} ({{ $request->assignedAccessory->tag ?? 'N/A' }}) (Model: {{ $request->assetModel->name ?? 'N/A' }})
                        @elseif ($request->type === 'General' && $request->requested_item_description)
                            @php
                                $itemCategory = $request->requested_item_category_type === 'accessory' ? 'Accessory' : 'Asset';
                                $itemColor = $request->requested_item_category_type === 'accessory' ? 'text-purple-800' : 'text-gray-800';
                            @endphp
                            <span class="font-semibold {{ $itemColor }}">{{ $itemCategory }} (General):</span> {{ Str::limit($request->requested_item_description, 50) }}
                        @elseif ($request->type === 'General' && $request->assetModel)
                            @php
                                $itemCategory = $request->assetModel->isAccessoryModel() ? 'Accessory' : 'Asset';
                                $itemColor = $request->assetModel->isAccessoryModel() ? 'text-purple-800' : 'text-gray-800';
                            @endphp
                            <span class="font-semibold {{ $itemColor }}">{{ $itemCategory }} (Model):</span> {{ $request->assetModel->name }}
                        @else
                            N/A
                        @endif
                    </td>
                    {{-- Request Type --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            {{ $request->type === 'Specific' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $request->type }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $request->needed_by_date?->format('Y-m-d') ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $request->created_at->format('Y-m-d') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            {{ $request->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $request->status === 'Fulfilled' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $request->status === 'Denied' || $request->status === 'Cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ $request->status }}
                        </span>
                    </td>
                    {{-- Fulfilled With (Asset or Accessory) --}}
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        @if ($request->fulfilledAsset)
                            <span class="badge bg-success">Asset:</span> {{ $request->fulfilledAsset->asset_tag }}
                        @elseif ($request->assignedAccessory)
                            <span class="badge bg-info">Accessory:</span> {{ $request->assignedAccessory->name }} ({{ $request->assignedAccessory->tag ?? 'N/A' }})
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        @if ($request->status === 'Pending')
                            <form action="{{ route('user.requests.cancel', $request) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-800"
                                        onclick="return confirm('Are you sure you want to cancel this request?')">
                                    Cancel
                                </button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">No asset or accessory requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4">
            {{ $userRequests->links() }}
        </div>
    </div>
</div>
@endsection