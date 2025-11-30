@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Asset</h1>
        <a href="{{ route('admin.assets.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Assets
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Asset Tag -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Asset Tag *</label>
                    <input type="text" name="asset_tag" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('asset_tag', $asset->asset_tag) }}">
                    @error('asset_tag')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Serial -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Serial Number *</label>
                    <input type="text" name="serial" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('serial', $asset->serial) }}">
                    @error('serial')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Model -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Model *</label>
                    <select name="model_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">— Select Model —</option>
                        @foreach($models as $model)
                            <option value="{{ $model->id }}" {{ (old('model_id') ?? $asset->model_id) == $model->id ? 'selected' : '' }}>
                                {{ $model->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('model_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                    <select name="status" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="Available" {{ (old('status') ?? $asset->status) == 'Available' ? 'selected' : '' }}>Available</option>
                        <option value="Assigned" {{ (old('status') ?? $asset->status) == 'Assigned' ? 'selected' : '' }}>Assigned</option>
                        <option value="In Repair" {{ (old('status') ?? $asset->status) == 'In Repair' ? 'selected' : '' }}>In Repair</option>
                        <option value="Lost" {{ (old('status') ?? $asset->status) == 'Lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        rows="3">{{ old('notes', $asset->notes) }}</textarea>
                    @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Purchase Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Date</label>
                    <input type="date" name="purchase_date"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}">
                    @error('purchase_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Purchase Cost -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Cost</label>
                    <input type="number" step="0.01" name="purchase_cost"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('purchase_cost', $asset->purchase_cost) }}">
                    @error('purchase_cost')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.assets.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                {{-- UPDATED BUTTON: "Update Asset" with specific purple color --}}
                <button type="submit" 
                        class="px-4 py-2 text-white rounded-md hover:opacity-90 transition-opacity shadow-sm"
                        style="background-color: rgba(213, 134, 225, 0.92);">
                    Update Asset
                </button>
            </div>
        </form>
    </div>
</div>
@endsection