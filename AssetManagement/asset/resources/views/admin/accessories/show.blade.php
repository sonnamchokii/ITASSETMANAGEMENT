@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Accessory Details: {{ $accessory->name }}</h1>
        <div class="space-x-3">
            <a href="{{ route('admin.accessories.edit', $accessory) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">
                Edit
            </a>
            <a href="{{ route('admin.accessories.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                ← Back to Accessories
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Accessory Name</label>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $accessory->name ?? '—' }}</p>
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

            <!-- Model -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Model</label>
                <p class="mt-1 text-sm text-gray-900">{{ $accessory->model?->name ?? '—' }}</p>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <p class="mt-1">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        {{ $accessory->status === 'Available' ? 'bg-green-100 text-green-800' : ($accessory->status === 'Assigned' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ $accessory->status }}
                    </span>
                </p>
            </div>

            <!-- Assigned To -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Assigned To</label>
                <p class="mt-1 text-sm text-gray-900">
                    {{ $accessory->assignedTo?->name ?? '—' }}
                    @if($accessory->assignedTo?->email) {{-- NEW: Display email if available --}}
                        <br><span class="text-xs text-gray-500">({{ $accessory->assignedTo->email }})</span>
                    @endif
                </p>
            </div>

            <!-- Checked Out At -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Checked Out Date</label>
                <p class="mt-1 text-sm text-gray-900">{{ $accessory->checked_out_at?->format('Y-m-d') ?? '—' }}</p>
            </div>

            <!-- Expected Checkin Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Expected Checkin Date</label>
                <p class="mt-1 text-sm text-gray-900">{{ $accessory->expected_checkin_date?->format('Y-m-d') ?? '—' }}</p>
            </div>

            <!-- Purchase Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Purchase Date</label>
                <p class="mt-1 text-sm text-gray-900">{{ $accessory->purchase_date?->format('Y-m-d') ?? '—' }}</p>
            </div>

            <!-- Purchase Cost -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Purchase Cost</label>
                <p class="mt-1 text-sm text-gray-900">
                    {{ $accessory->purchase_cost ? '$' . number_format($accessory->purchase_cost, 2) : '—' }}
                </p>
            </div>

            <!-- Notes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <p class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $accessory->notes ?? '—' }}</p>
            </div>

            <!-- Timestamps -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Created At</label>
                <p class="mt-1 text-sm text-gray-900">{{ $accessory->created_at->format('Y-m-d H:i') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                <p class="mt-1 text-sm text-gray-900">{{ $accessory->updated_at->format('Y-m-d H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection