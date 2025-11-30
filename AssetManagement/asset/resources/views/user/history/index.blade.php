{{-- resources/views/user/history/index.blade.php --}}
@extends('layouts.user')

@section('header_title', 'My Personal History')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">My Personal History</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Assigned Assets Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Currently Assigned Assets</h2>
        @if($assignedAssets->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Asset Tag</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Serial</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Model</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Checked Out At</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($assignedAssets as $asset)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $asset->asset_tag }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $asset->serial }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $asset->model?->name ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $asset->checked_out_at?->format('Y-m-d') ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $asset->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">No assets currently assigned to you.</p>
        @endif
    </div>

    <!-- Assigned Accessories Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Currently Assigned Accessories</h2>
        @if($assignedAccessories->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tag</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Serial</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Model</th> {{-- Display Model --}}
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Checked Out At</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($assignedAccessories as $accessory)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->tag ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->serial ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->model->name ?? '—' }}</td> {{-- Display Model --}}
                                <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->checked_out_at?->format('Y-m-d') ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $accessory->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">No accessories currently assigned to you.</p>
        @endif
    </div>

    <!-- Asset Request History Section -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">My Request History</h2> {{-- Updated title --}}
        @if($userRequests->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Request ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested Item</th> {{-- New column --}}
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Needed By</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested On</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fulfilled With</th> {{-- New column --}}
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admin Notes</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($userRequests as $request)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $request->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($request->type === 'Specific' && $request->asset)
                                        <span class="font-semibold">Asset:</span> {{ $request->asset->asset_tag }} ({{ $request->assetModel->name ?? 'N/A' }})
                                    @elseif ($request->type === 'General' && $request->assetModel)
                                        <span class="font-semibold">Model:</span> {{ $request->assetModel->name }}
                                    @else
                                        N/A
                                    @endif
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
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($request->fulfilledAsset)
                                        Asset: {{ $request->fulfilledAsset->asset_tag }}
                                    @elseif ($request->assignedAccessory)
                                        Accessory: {{ $request->assignedAccessory->name }} ({{ $request->assignedAccessory->tag ?? 'N/A' }})
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ Str::limit($request->admin_notes, 50) ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">No requests in your history.</p>
        @endif
    </div>
</div>
@endsection