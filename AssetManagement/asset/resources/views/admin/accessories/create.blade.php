@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Add New Accessory</h1>
        <a href="{{ route('admin.accessories.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Accessories
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.accessories.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Accessory Name *</label>
                    <input type="text" name="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('name') is-invalid @enderror"
                        value="{{ old('name') }}">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Tag -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Accessory Tag *</label>
                    <input type="text" name="tag" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('tag') is-invalid @enderror"
                        value="{{ old('tag') }}">
                    @error('tag')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Serial Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Serial Number *</label>
                    <input type="text" name="serial" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('serial') is-invalid @enderror"
                        value="{{ old('serial') }}">
                    @error('serial')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Asset Model -->
                <div>
                    <label for="model_id" class="block text-sm font-medium text-gray-700 mb-1">Accessory Model (Optional)</label>
                    <select name="model_id" id="model_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('model_id') is-invalid @enderror">
                        <option value="">— Select a Model —</option>
                        @foreach($models as $model)
                            <option value="{{ $model->id }}" {{ old('model_id') == $model->id ? 'selected' : '' }}>{{ $model->name }}</option>
                        @endforeach
                    </select>
                    @error('model_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                    <textarea name="notes"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('notes') is-invalid @enderror"
                        rows="3">{{ old('notes') }}</textarea>
                    @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Purchase Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Date (Optional)</label>
                    <input type="date" name="purchase_date"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('purchase_date') is-invalid @enderror"
                        value="{{ old('purchase_date') }}">
                    @error('purchase_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Purchase Cost -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Cost (Optional)</label>
                    <input type="number" step="0.01" name="purchase_cost"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('purchase_cost') is-invalid @enderror"
                        value="{{ old('purchase_cost') }}">
                    @error('purchase_cost')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Divider or separator -->
                <div class="md:col-span-2 border-t border-gray-200 my-4"></div>

                <!-- Initial Assignment (Optional) -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Initial Assignment (Optional)</h3>
                </div>

                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Assign To User (Optional)</label>
                    <select name="user_id" id="user_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('user_id') is-invalid @enderror">
                        <option value="">— Don't Assign (Available) —</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div id="assigned_dates_fields" class="md:col-span-1">
                    <div class="mb-4">
                        <label for="checked_out_at" class="block text-sm font-medium text-gray-700 mb-1">Assigned Date (Defaults to Today if user selected)</label>
                        <input type="date" name="checked_out_at" id="checked_out_at"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('checked_out_at') is-invalid @enderror"
                            value="{{ old('checked_out_at', now()->format('Y-m-d')) }}">
                        @error('checked_out_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="expected_checkin_date" class="block text-sm font-medium text-gray-700 mb-1">Expected Checkin Date (Optional)</label>
                        <input type="date" name="expected_checkin_date" id="expected_checkin_date"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('expected_checkin_date') is-invalid @enderror"
                            value="{{ old('expected_checkin_date') }}">
                        @error('expected_checkin_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <!-- Status is set automatically based on user_id, no need for manual select here for initial create -->
                <input type="hidden" name="status" value="Available">

            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.accessories.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                {{-- UPDATED BUTTON COLOR --}}
                <button type="submit" 
                        class="px-4 py-2 text-white rounded-md hover:opacity-90 transition-opacity"
                        style="background-color: rgba(213, 134, 225, 0.92);">
                    Save Accessory
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const userIdSelect = document.getElementById('user_id');
        const assignedDatesFields = document.getElementById('assigned_dates_fields');
        const checkedOutAtInput = document.getElementById('checked_out_at');

        function toggleAssignedFields() {
            if (userIdSelect.value) {
                assignedDatesFields.style.display = 'block';
                if (!checkedOutAtInput.value) {
                    checkedOutAtInput.valueAsDate = new Date();
                }
            } else {
                assignedDatesFields.style.display = 'none';
                checkedOutAtInput.value = '';
                document.getElementById('expected_checkin_date').value = '';
            }
        }

        userIdSelect.addEventListener('change', toggleAssignedFields);

        toggleAssignedFields(); // Call on load to set initial state
    });
</script>
@endsection