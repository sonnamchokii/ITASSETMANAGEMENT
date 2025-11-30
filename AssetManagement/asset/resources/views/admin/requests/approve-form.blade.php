{{-- resources/views/admin/requests/approve-form.blade.php --}}
@extends('layouts.app') {{-- Assuming your admin layout is 'layouts.app' --}}

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Approve Request #{{ $request->id }}</h1>
        <a href="{{ route('admin.requests.show', $request) }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Request
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Request Details</h2>
        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm font-medium text-gray-600">Requested By:</p>
                <p class="font-bold text-gray-900">{{ $request->user->name ?? 'N/A' }} ({{ $request->user->email ?? 'N/A' }})</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">Request Type:</p>
                <p class="font-bold text-gray-900">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        {{ $request->type === 'Specific' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $request->type }}
                    </span>
                </p>
            </div>

            {{-- Display Requested Item based on request type and data --}}
            @if ($request->type === 'Specific' && $request->asset)
                <div>
                    <p class="text-sm font-medium text-gray-600">Specific Asset Requested:</p>
                    <p class="font-bold text-gray-900">{{ $request->asset->asset_tag }} ({{ $request->asset->model->name ?? 'N/A' }})</p>
                </div>
            @elseif ($request->type === 'Specific' && $request->assignedAccessory)
                <div>
                    <p class="text-sm font-medium text-gray-600">Specific Accessory Requested:</p>
                    <p class="font-bold text-gray-900">{{ $request->assignedAccessory->name }} (Tag: {{ $request->assignedAccessory->tag ?? 'N/A' }})</p>
                </div>
            @elseif ($request->type === 'General' && $request->requested_item_description)
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-600">General Item Description ({{ ucfirst($request->requested_item_category_type) }}):</p>
                    <p class="font-bold text-gray-900">{{ $request->requested_item_description }}</p>
                </div>
            @elseif ($request->type === 'General' && $request->assetModel)
                <div>
                    <p class="text-sm font-medium text-gray-600">General Model Requested:</p>
                    <p class="font-bold text-gray-900">{{ $request->assetModel->name }} ({{ $request->assetModel->category ?? 'N/A' }})</p>
                </div>
            @endif
            <div>
                <p class="text-sm font-medium text-gray-600">Needed By Date:</p>
                <p class="font-bold text-gray-900">{{ $request->needed_by_date?->format('Y-m-d') ?? '—' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-600">Justification:</p>
                <p class="text-gray-900">{{ $request->justification }}</p>
            </div>
        </div>

        <hr class="my-6 border-gray-200">

        <h2 class="text-xl font-semibold text-green-700 mb-4">Fulfill Request</h2>

        <form action="{{ route('admin.requests.approve', $request) }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                @if($itemTypeToAssign && $availableItems->isNotEmpty())
                    <div>
                        <label for="assignable_item_id" class="block text-sm font-medium text-gray-700 mb-1">Select {{ ucfirst($itemTypeToAssign) }} to Assign *</label>
                        <select name="assignable_item_id" id="assignable_item_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('assignable_item_id') is-invalid @enderror">
                            <option value="">— Choose an Available {{ ucfirst($itemTypeToAssign) }} —</option>
                            @foreach($availableItems as $item)
                                <option value="{{ $item->id }}"
                                    {{ (old('assignable_item_id', $specificRequestedItemId) == $item->id) ? 'selected' : '' }}>
                                    @if($itemTypeToAssign === 'asset')
                                        {{ $item->asset_tag }} (Serial: {{ $item->serial }}) - {{ $item->model->name ?? 'N/A' }}
                                    @elseif($itemTypeToAssign === 'accessory')
                                        {{ $item->name }} (Tag: {{ $item->tag ?? 'N/A' }}) - {{ $item->model->name ?? 'N/A' }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('assignable_item_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        {{-- No hidden input for item type needed as controller determines from request object --}}
                    </div>
                @else
                    <div class="md:col-span-2">
                        <p class="text-red-600 font-semibold">
                            @if($itemTypeToAssign)
                                No available {{ $itemTypeToAssign }}s found for this request.
                            @else
                                Could not determine item type for fulfillment.
                            @endif
                            Cannot approve at this time.
                        </p>
                        <p class="text-sm text-gray-600">Consider rejecting this request, or adding more inventory.</p>
                    </div>
                @endif

                <div>
                    <label for="checked_out_at" class="block text-sm font-medium text-gray-700 mb-1">Assigned Date (Defaults to Today)</label>
                    <input type="date" name="checked_out_at" id="checked_out_at"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('checked_out_at') is-invalid @enderror"
                        value="{{ old('checked_out_at', now()->format('Y-m-d')) }}">
                    @error('checked_out_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="expected_checkin_date" class="block text-sm font-medium text-gray-700 mb-1">Expected Check-in Date (Optional)</label>
                    <input type="date" name="expected_checkin_date" id="expected_checkin_date"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('expected_checkin_date') is-invalid @enderror"
                        value="{{ old('expected_checkin_date', $request->needed_by_date?->format('Y-m-d')) }}">
                    @error('expected_checkin_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Admin Notes (Optional)</label>
                <textarea name="admin_notes" id="admin_notes"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 @error('admin_notes') is-invalid @enderror"
                    rows="4">{{ old('admin_notes') }}</textarea>
                @error('admin_notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.requests.show', $request) }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700
                                @if(!$itemTypeToAssign || $availableItems->isEmpty()) opacity-50 cursor-not-allowed @endif"
                        @if(!$itemTypeToAssign || $availableItems->isEmpty()) disabled @endif>
                    ✓ Approve & Checkout
                </button>
            </div>
        </form>
    </div>
</div>
@endsection