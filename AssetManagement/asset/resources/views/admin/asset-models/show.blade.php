@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Model Details: {{ $assetModel->name }}</h1>
        <div class="space-x-3">
            <a href="{{ route('admin.asset-models.edit', $assetModel) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">
                Edit Model
            </a>
            <a href="{{ route('admin.asset-models.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                ← Back to Models
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Model Name</label>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $assetModel->name }}</p>
            </div>

            <!-- Manufacturer -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Manufacturer</label>
                <p class="mt-1 text-gray-900">{{ $assetModel->manufacturer ?? '—' }}</p>
            </div>

            <!-- Category -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Category</label>
                <p class="mt-1 text-gray-900">{{ $assetModel->category ?? '—' }}</p>
            </div>

            <!-- Depreciation Period -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Depreciation Period</label>
                <p class="mt-1 text-gray-900">
                    {{ $assetModel->depreciation_period ? $assetModel->depreciation_period . ' months' : 'None' }}
                </p>
            </div>

            <!-- Requestable -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Requestable by Users?</label>
                <p class="mt-1">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        {{ $assetModel->is_requestable ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $assetModel->is_requestable ? 'Yes' : 'No' }}
                    </span>
                </p>
            </div>

            <!-- Total Assets Count -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Total Assets of this Model</label>
                <p class="mt-1 text-gray-900">{{ $assetModel->assets->count() }}</p>
            </div>

            <!-- Total Accessories Count --> {{-- NEW: Display accessory count --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Total Accessories of this Model</label>
                <p class="mt-1 text-gray-900">{{ $assetModel->accessories->count() }}</p>
            </div>

            <!-- Description -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <p class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $assetModel->description ?? '—' }}</p>
            </div>

            <!-- Timestamps -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Created At</label>
                <p class="mt-1 text-sm text-gray-900">{{ $assetModel->created_at->format('Y-m-d H:i') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                <p class="mt-1 text-sm text-gray-900">{{ $assetModel->updated_at->format('Y-m-d H:i') }}</p>
            </div>

        </div>
    </div>
</div>
@endsection