@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Asset Details</h1>
        <div class="space-x-3">
            <a href="{{ route('admin.assets.edit', $asset) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-md">
                Edit
            </a>
            <a href="{{ route('admin.assets.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">
                ← Back to Assets
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Asset Tag -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Asset Tag</label>
                <p class="mt-1 text-sm text-gray-900">{{ $asset->asset_tag }}</p>
            </div>

            <!-- Serial -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Serial Number</label>
                <p class="mt-1 text-sm text-gray-900">{{ $asset->serial }}</p>
            </div>

            <!-- Model -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Model</label>
                <p class="mt-1 text-sm text-gray-900">{{ $asset->model?->name ?? '—' }}</p>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <p class="mt-1">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        {{ $asset->status === 'Available' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ $asset->status }}
                    </span>
                </p>
            </div>

            <!-- Assigned To -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Assigned To</label>
                <p class="mt-1 text-sm text-gray-900">
                    {{ $asset->assignedTo?->name ?? '—' }}
                    @if($asset->assignedTo?->email) {{-- NEW: Display email if available --}}
                        <br><span class="text-xs text-gray-500">({{ $asset->assignedTo->email }})</span>
                    @endif
                </p>
            </div>

            <!-- Purchase Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Purchase Date</label>
                <p class="mt-1 text-sm text-gray-900">{{ $asset->purchase_date?->format('Y-m-d') ?? '—' }}</p>
            </div>

            <!-- Purchase Cost -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Purchase Cost</label>
                <p class="mt-1 text-sm text-gray-900">
                    {{ $asset->purchase_cost ? '$' . number_format($asset->purchase_cost, 2) : '—' }}
                </p>
            </div>

            <!-- Checked Out At -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Checked Out Date</label>
                <p class="mt-1 text-sm text-gray-900">{{ $asset->checked_out_at?->format('Y-m-d') ?? '—' }}</p>
            </div>

            <!-- Expected Checkin Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Expected Checkin Date</label>
                <p class="mt-1 text-sm text-gray-900">{{ $asset->expected_checkin_date?->format('Y-m-d') ?? '—' }}</p>
            </div>

            <!-- Notes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <p class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $asset->notes ?? '—' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection