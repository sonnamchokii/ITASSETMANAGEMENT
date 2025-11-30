@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Asset & Accessory Requests</h1>
        {{-- No "Add New" for requests as users create them --}}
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
        {{-- WRAPPER FOR TABLE WITH HORIZONTAL SCROLLING --}}
        <div class="overflow-x-auto"> {{-- ADDED: overflow-x-auto here --}}
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Needed By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested On</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fulfilled Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($requests as $request)
                    <tr>
                        {{-- REQUESTED BY --}}
                        <td class="px-6 py-4 whitespace-nowrap">{{ $request->user->name ?? 'N/A' }}</td>

                        {{-- REQUESTED ITEM (Dynamic Display) --}}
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

                        {{-- TYPE --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                {{ $request->type === 'Specific' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $request->type }}
                            </span>
                        </td>

                        {{-- NEEDED BY --}}
                        <td class="px-6 py-4 whitespace-nowrap">{{ $request->needed_by_date?->format('Y-m-d') ?? '—' }}</td>

                        {{-- REQUESTED ON --}}
                        <td class="px-6 py-4 whitespace-nowrap">{{ $request->created_at->format('Y-m-d') }}</td>

                        {{-- STATUS --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                {{ $request->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $request->status === 'Fulfilled' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $request->status === 'Denied' || $request->status === 'Cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $request->status }}
                            </span>
                        </td>

                        {{-- FULFILLED ITEM (Display which specific item fulfilled the request) --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if ($request->fulfilledAsset)
                                <span class="badge bg-success">Asset:</span>
                                <a href="{{ route('admin.assets.show', $request->fulfilledAsset) }}" class="underline">
                                    {{ $request->fulfilledAsset->asset_tag }}
                                </a>
                            @elseif ($request->assignedAccessory)
                                <span class="badge bg-info">Accessory:</span>
                                <a href="{{ route('admin.accessories.show', $request->assignedAccessory) }}" class="underline">
                                    {{ $request->assignedAccessory->name }} ({{ $request->assignedAccessory->tag ?? 'N/A' }})
                                </a>
                            @else
                                —
                            @endif
                        </td>

                        {{-- ACTIONS --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.requests.show', $request) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">View</a>
                            @if ($request->status === 'Pending')
                                <a href="{{ route('admin.requests.approve-form', $request) }}" class="text-green-600 hover:text-green-900 mr-2">Approve</a>
                                <a href="{{ route('admin.requests.reject-form', $request) }}" class="text-red-600 hover:text-red-900">Reject</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">No asset or accessory requests found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div> {{-- END WRAPPER FOR TABLE WITH SCROLLING --}}

        <div class="px-6 py-4">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection