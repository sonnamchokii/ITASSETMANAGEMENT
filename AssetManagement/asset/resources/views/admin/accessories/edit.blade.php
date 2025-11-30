@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Accessory: {{ $accessory->name }}</h1>
        <a href="{{ route('admin.accessories.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Accessories
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.accessories.update', $accessory->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Accessory Name *</label>
                    <input type="text" name="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('name') is-invalid @enderror"
                        value="{{ old('name', $accessory->name) }}">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Tag -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Accessory Tag *</label>
                    <input type="text" name="tag" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('tag') is-invalid @enderror"
                        value="{{ old('tag', $accessory->tag) }}">
                    @error('tag')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Serial -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Serial Number *</label>
                    <input type="text" name="serial" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('serial') is-invalid @enderror"
                        value="{{ old('serial', $accessory->serial) }}">
                    @error('serial')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Model -->
                <div>
                    <label for="model_id" class="block text-sm font-medium text-gray-700 mb-1">Accessory Model (Optional)</label>
                    <select name="model_id" id="model_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('model_id') is-invalid @enderror">
                        <option value="">— Select a Model —</option>
                        @foreach($models as $model)
                            <option value="{{ $model->id }}" {{ (old('model_id') ?? $accessory->model_id) == $model->id ? 'selected' : '' }}>
                                {{ $model->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('model_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                    <select name="status" id="status" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('status') is-invalid @enderror">
                        <option value="Available" {{ (old('status') ?? $accessory->status) == 'Available' ? 'selected' : '' }}>Available</option>
                        <option value="Assigned" {{ (old('status') ?? $accessory->status) == 'Assigned' ? 'selected' : '' }}>Assigned</option>
                        <option value="In Repair" {{ (old('status') ?? $accessory->status) == 'In Repair' ? 'selected' : '' }}>In Repair</option>
                        <option value="Lost" {{ (old('status') ?? $accessory->status) == 'Lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Assigned To (Optional) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assigned To (Optional)</label>
                    <select name="user_id" id="user_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('user_id') is-invalid @enderror">
                        <option value="">— Unassigned —</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ (old('user_id') ?? $accessory->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div id="assigned_dates_fields" class="md:col-span-1">
                    <div class="mb-4">
                        <label for="checked_out_at" class="block text-sm font-medium text-gray-700 mb-1">Checked Out Date</label>
                        <input type="date" name="checked_out_at" id="checked_out_at"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('checked_out_at') is-invalid @enderror"
                            value="{{ old('checked_out_at', $accessory->checked_out_at?->format('Y-m-d')) }}">
                        @error('checked_out_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="expected_checkin_date" class="block text-sm font-medium text-gray-700 mb-1">Expected Checkin Date (Optional)</label>
                        <input type="date" name="expected_checkin_date" id="expected_checkin_date"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('expected_checkin_date') is-invalid @enderror"
                            value="{{ old('expected_checkin_date', $accessory->expected_checkin_date?->format('Y-m-d')) }}">
                        @error('expected_checkin_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Purchase Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Date (Optional)</label>
                    <input type="date" name="purchase_date"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('purchase_date') is-invalid @enderror"
                        value="{{ old('purchase_date', $accessory->purchase_date?->format('Y-m-d')) }}">
                    @error('purchase_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Purchase Cost -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Cost (Optional)</label>
                    <input type="number" step="0.01" name="purchase_cost"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('purchase_cost') is-invalid @enderror"
                        value="{{ old('purchase_cost', $accessory->purchase_cost) }}">
                    @error('purchase_cost')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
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
                {{-- UPDATED BUTTON COLOR --}}
                <button type="submit" 
                        class="px-4 py-2 text-white rounded-md hover:opacity-90 transition-opacity"
                        style="background-color: rgba(213, 134, 225, 0.92);">
                    Update Accessory
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const userIdSelect = document.getElementById('user_id');
        const statusSelect = document.getElementById('status');
        const assignedDatesFields = document.getElementById('assigned_dates_fields');
        const checkedOutAtInput = document.getElementById('checked_out_at');

        function toggleAssignedFields() {
            if (userIdSelect.value && statusSelect.value === 'Assigned') {
                assignedDatesFields.style.display = 'block';
                // If user is assigned and checked_out_at is empty, default to today
                if (!checkedOutAtInput.value) {
                    checkedOutAtInput.valueAsDate = new Date();
                }
            } else {
                assignedDatesFields.style.display = 'none';
                // Clear dates if unassigned or status is not 'Assigned'
                checkedOutAtInput.value = '';
                document.getElementById('expected_checkin_date').value = '';
            }
        }

        userIdSelect.addEventListener('change', toggleAssignedFields);
        statusSelect.addEventListener('change', toggleAssignedFields);

        toggleAssignedFields(); // Call on load to set initial state
    });
</script>
@endsection