{{-- resources/views/admin/requests/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Request Details (#{{ $request->id }})</h1>
        <div class="space-x-3">
            <a href="{{ route('admin.requests.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">
                ← Back to Requests
            </a>
            @if ($request->status === 'Pending')
                <a href="{{ route('admin.requests.approve-form', $request) }}" class="bg-green-600 text-white px-4 py-2 rounded-md">
                    Approve
                </a>
                <a href="{{ route('admin.requests.reject-form', $request) }}" class="bg-red-600 text-white px-4 py-2 rounded-md">
                    Reject
                </a>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Requested By</label>
                <p class="mt-1 text-sm text-gray-900">{{ $request->user->name ?? 'N/A' }} ({{ $request->user->email ?? 'N/A' }})</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Requested Item</label>
                <p class="mt-1 text-sm text-gray-900">
                    @if ($request->type === 'Specific' && $request->asset)
                        <span class="font-semibold">Specific Asset:</span> {{ $request->asset->asset_tag }} ({{ $request->assetModel->name ?? 'N/A' }})
                    @elseif ($request->type === 'Specific' && $request->assignedAccessory)
                        <span class="font-semibold">Specific Accessory:</span> {{ $request->assignedAccessory->name }} ({{ $request->assignedAccessory->tag ?? 'N/A' }}) (Model: {{ $request->assetModel->name ?? 'N/A' }})
                    @elseif ($request->type === 'General' && $request->requested_item_description)
                        <span class="font-semibold">General Item ({{ ucfirst($request->requested_item_category_type) }}):</span> {{ $request->requested_item_description }}
                    @elseif ($request->type === 'General' && $request->assetModel)
                        <span class="font-semibold">General Model:</span> {{ $request->assetModel->name }}
                    @else
                        N/A
                    @endif
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Request Type</label>
                <p class="mt-1 text-sm text-gray-900">{{ $request->type ?? '—' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Needed By Date</label>
                <p class="mt-1 text-sm text-gray-900">{{ $request->needed_by_date?->format('Y-m-d') ?? '—' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Requested On</label>
                <p class="mt-1 text-sm text-gray-900">{{ $request->created_at->format('Y-m-d H:i') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Current Status</label>
                <p class="mt-1">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        {{ $request->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $request->status === 'Fulfilled' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $request->status === 'Denied' || $request->status === 'Cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ $request->status }}
                    </span>
                </p>
            </div>
            @if ($request->fulfilledAsset)
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fulfilled By Specific Asset</label>
                    <p class="mt-1 text-sm text-gray-900">
                        <a href="{{ route('admin.assets.show', $request->fulfilledAsset) }}" class="text-blue-600 hover:underline">
                            {{ $request->fulfilledAsset->asset_tag }} (Serial: {{ $request->fulfilledAsset->serial }})
                        </a>
                    </p>
                </div>
            @elseif ($request->assignedAccessory)
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fulfilled By Specific Accessory</label>
                    <p class="mt-1 text-sm text-gray-900">
                        <a href="{{ route('admin.accessories.show', $request->assignedAccessory) }}" class="text-purple-600 hover:underline">
                            {{ $request->assignedAccessory->name }} (Tag: {{ $request->assignedAccessory->tag ?? 'N/A' }})
                        </a>
                    </p>
                </div>
            @endif
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Justification</label>
                <p class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $request->justification ?? '—' }}</p>
            </div>
            @if ($request->admin_notes)
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Admin Notes</label>
                <p class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $request->admin_notes }}</p>
            </div>
            @endif
            @if ($request->processed_at)
            <div>
                <label class="block text-sm font-medium text-gray-700">Processed At</label>
                <p class="mt-1 text-sm text-gray-900">{{ $request->processed_at->format('Y-m-d H:i') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection