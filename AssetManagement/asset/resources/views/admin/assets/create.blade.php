@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Create New Asset</h1>
        <a href="{{ route('admin.assets.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Assets
        </a>
    </div>

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.assets.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Asset Tag -->
                <div>
                    <label for="asset_tag" class="block text-sm font-medium text-gray-700 mb-1">Asset Tag *</label>
                    <input type="text" name="asset_tag" id="asset_tag"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('asset_tag') }}" required>
                    @error('asset_tag')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Serial -->
                <div>
                    <label for="serial" class="block text-sm font-medium text-gray-700 mb-1">Serial Number *</label>
                    <input type="text" name="serial" id="serial"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('serial') }}" required>
                    @error('serial')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Asset Model -->
                <div>
                    <label for="model_id" class="block text-sm font-medium text-gray-700 mb-1">Asset Model *</label>
                    <select name="model_id" id="model_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        required>
                        <option value="">— Select an Asset Model —</option>
                        @foreach($models as $model)
                            <option value="{{ $model->id }}" {{ old('model_id') == $model->id ? 'selected' : '' }}>{{ $model->name }}</option>
                        @endforeach
                    </select>
                    @error('model_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Purchase Date -->
                <div>
                    <label for="purchase_date" class="block text-sm font-medium text-gray-700 mb-1">Purchase Date (Optional)</label>
                    <input type="date" name="purchase_date" id="purchase_date"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('purchase_date') }}">
                    @error('purchase_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Purchase Cost -->
                <div>
                    <label for="purchase_cost" class="block text-sm font-medium text-gray-700 mb-1">Purchase Cost (Optional)</label>
                    <input type="number" step="0.01" name="purchase_cost" id="purchase_cost"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        value="{{ old('purchase_cost') }}">
                    @error('purchase_cost')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Divider or separator -->
                <div class="md:col-span-2 border-t border-gray-200 my-4"></div>

                <!-- Assign To (Optional) -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Initial Assignment (Optional)</h3>
                </div>

                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Assign To User (Optional)</label>
                    <select name="user_id" id="user_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">— Don't Assign (Available) —</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div id="assigned_dates_fields">
                    <div class="mb-4">
                        <label for="checked_out_at" class="block text-sm font-medium text-gray-700 mb-1">Assigned Date (Defaults to Today if user selected)</label>
                        <input type="date" name="checked_out_at" id="checked_out_at"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                            value="{{ old('checked_out_at', now()->format('Y-m-d')) }}">
                        @error('checked_out_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="expected_checkin_date" class="block text-sm font-medium text-gray-700 mb-1">Expected Checkin Date (Optional)</label>
                        <input type="date" name="expected_checkin_date" id="expected_checkin_date"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                            value="{{ old('expected_checkin_date') }}">
                        @error('expected_checkin_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                        >{{ old('notes') }}</textarea>
                    @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.assets.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                {{-- UPDATED BUTTON COLOR --}}
                <button type="submit" 
                        class="px-4 py-2 text-white rounded-md hover:opacity-90 transition-opacity"
                        style="background-color: rgba(213, 134, 225, 0.92);">
                    Create Asset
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

        toggleAssignedFields();
    });
</script>
@endsection