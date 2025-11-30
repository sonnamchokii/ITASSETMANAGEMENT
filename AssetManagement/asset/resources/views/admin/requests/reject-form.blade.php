{{-- resources/views/admin/requests/reject-form.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Reject Request (#{{ $request->id }})</h1>
        <a href="{{ route('admin.requests.show', $request) }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Request
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-lg text-gray-700 mb-4">
            You are about to reject the request from <span class="font-semibold">{{ $request->user->name ?? 'N/A' }}</span> for a
            <span class="font-semibold">
                @if ($request->type === 'Specific' && $request->asset)
                    Specific Asset: {{ $request->asset->asset_tag }} ({{ $request->assetModel->name ?? 'N/A' }})
                @elseif ($request->type === 'Specific' && $request->assignedAccessory)
                    Specific Accessory: {{ $request->assignedAccessory->name }} ({{ $request->assignedAccessory->tag ?? 'N/A' }}) (Model: {{ $request->assetModel->name ?? 'N/A' }})
                @elseif ($request->type === 'General' && $request->requested_item_description)
                    General Item ({{ ucfirst($request->requested_item_category_type) }}): {{ Str::limit($request->requested_item_description, 100) }}
                @elseif ($request->type === 'General' && $request->assetModel)
                    General Model: {{ $request->assetModel->name }}
                @else
                    N/A
                @endif
            </span>.
            Please provide a clear reason for the rejection.
        </p>
        <p class="text-sm text-gray-600 mb-6">
            Justification: <span class="italic">"{{ Str::limit($request->justification, 100) }}"</span>
        </p>

        <form action="{{ route('admin.requests.reject', $request) }}" method="POST">
            @csrf

            <!-- Admin Notes for Rejection -->
            <div>
                <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Reason for Rejection *</label>
                <textarea name="admin_notes" id="admin_notes" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 @error('admin_notes') is-invalid @enderror"
                    rows="5">{{ old('admin_notes') }}</textarea>
                @error('admin_notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.requests.show', $request) }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    ✗ Reject Request
                </button>
            </div>
        </form>
    </div>
</div>
@endsection