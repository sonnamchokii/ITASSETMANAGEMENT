@extends('layouts.app') {{-- Assumed base layout, adjust if you use a different one --}}

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Checkout Accessory: {{ $accessory->tag }}</h1>
    <a href="{{ route('admin.accessories.index') }}" class="text-gray-600 hover:text-gray-900">
        ← Back to Accessories
    </a>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.accessories.checkout', $accessory) }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Accessory Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Accessory Name</label> {{-- CHANGED: Label for Name --}}
                <p class="mt-1 text-sm text-gray-900">{{ $accessory->name ?? '—' }}</p> {{-- CHANGED: Display name --}}
            </div>

            <!-- Status (pre-selected to Assigned) -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="Assigned" selected>Assigned</option>
                    <option value="Available">Available</option>
                    <option value="In Repair">In Repair</option>
                    <option value="Lost">Lost</option>
                </select>
            </div>

            <!-- Checkout to: User -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Checkout to User *</label>
                <select name="user_id" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">— Select a User —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Notes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                    rows="3">{{ old('notes', $accessory->notes) }}</textarea>
                @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.accessories.index') }}"
                class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                Cancel
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                ✓ Checkout
            </button>
        </div>
    </form>
</div>
@endsection