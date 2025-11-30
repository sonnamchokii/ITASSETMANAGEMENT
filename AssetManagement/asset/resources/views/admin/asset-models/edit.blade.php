@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Asset Model: {{ $assetModel->name }}</h1>
        <a href="{{ route('admin.asset-models.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Models
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.asset-models.update', $assetModel->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Model Name *</label>
                    <input type="text" name="name" id="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('name', $assetModel->name) }}">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Manufacturer -->
                <div>
                    <label for="manufacturer" class="block text-sm font-medium text-gray-700 mb-1">Manufacturer (Optional)</label>
                    <input type="text" name="manufacturer" id="manufacturer"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('manufacturer', $assetModel->manufacturer) }}">
                    @error('manufacturer')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category (Optional)</label>
                    <select name="category" id="category"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">— Select Category —</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ (old('category') ?? $assetModel->category) == $category ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                
                <!-- Depreciation Period -->
                <div>
                    <label for="depreciation_period" class="block text-sm font-medium text-gray-700 mb-1">
                        Depreciation Period (Months/Years until Depreciation)
                    </label>
                    <input type="number" name="depreciation_period" id="depreciation_period"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('depreciation_period', $assetModel->depreciation_period) }}" min="0">
                    @error('depreciation_period')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>


                <!-- Is Requestable -->
                <div class="md:col-span-2 flex items-center mt-2">
                    <input type="hidden" name="is_requestable" value="0">
                    <input type="checkbox" name="is_requestable" id="is_requestable" value="1"
                        class="h-4 w-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                        {{ (old('is_requestable') ?? $assetModel->is_requestable) ? 'checked' : '' }}>
                    <label for="is_requestable" class="ml-2 block text-sm text-gray-900">
                        Allow users to request this model
                    </label>
                    @error('is_requestable')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                
                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >{{ old('description', $assetModel->description) }}</textarea>
                    @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.asset-models.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                {{-- UPDATED BUTTON COLOR --}}
                <button type="submit" 
                        class="px-4 py-2 text-white rounded-md hover:opacity-90 transition-opacity shadow-sm"
                        style="background-color: rgba(213, 134, 225, 0.92);">
                    Update Model
                </button>
            </div>
        </form>
    </div>
</div>
@endsection