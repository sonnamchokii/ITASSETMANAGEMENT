<!-- resources/views/admin/assets/checkin-form.blade.php -->

@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Checkin Asset: {{ $asset->asset_tag }}</h1>
        <a href="{{ route('admin.assets.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Assets
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.assets.checkin', $asset) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Model -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Model</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $asset->model?->name ?? '—' }}</p>
                </div>

                <!-- Asset Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Asset Name</label>
                    <input type="text" name="asset_name"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('asset_name', $asset->asset_tag) }}">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="Available" selected>Available</option>
                        <option value="Assigned">Assigned</option>
                        <option value="In Repair">In Repair</option>
                        <option value="Lost">Lost</option>
                    </select>
                </div>

                <!-- Checkin Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Checkin Date</label>
                    <input type="date" name="checked_in_at" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('checked_in_at', now()->format('Y-m-d')) }}">
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea name="notes"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        rows="3">{{ old('notes', $asset->notes) }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.assets.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    ✓ Checkin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection