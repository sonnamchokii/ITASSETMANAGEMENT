{{-- resources/views/admin/accessories/checkin-form.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Checkin Accessory: {{ $accessory->name }}</h1>
        <a href="{{ route('admin.accessories.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Accessories
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.accessories.checkin', $accessory) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Accessory Name</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $accessory->name ?? '—' }}</p>
                </div>

                <!-- Tag -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Accessory Tag</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $accessory->tag ?? '—' }}</p>
                </div>

                <!-- Serial -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Serial Number</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $accessory->serial ?? '—' }}</p>
                </div>

                <!-- Currently Assigned To -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Currently Assigned To</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $accessory->assignedTo?->name ?? '—' }}</p>
                </div>

                <!-- New Status (upon checkin) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status After Checkin *</label>
                    <select name="status" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('status') is-invalid @enderror">
                        <option value="Available" {{ old('status') == 'Available' ? 'selected' : '' }}>Available</option>
                        <option value="In Repair" {{ old('status') == 'In Repair' ? 'selected' : '' }}>In Repair</option>
                        <option value="Lost" {{ old('status') == 'Lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Checkin Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Checkin Date *</label>
                    <input type="date" name="checked_in_at" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('checked_in_at') is-invalid @enderror"
                        value="{{ old('checked_in_at', now()->format('Y-m-d')) }}">
                    @error('checked_in_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                    <textarea name="notes"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('notes') is-invalid @enderror"
                        rows="3">{{ old('notes', $accessory->notes) }}</textarea>
                    @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.accessories.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    ✓ Checkin Accessory
                </button>
            </div>
        </form>
    </div>
</div>
@endsection