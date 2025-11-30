{{-- resources/views/user/accessories_requests/create.blade.php --}}
@extends('layouts.user')

@section('header_title', 'Request New General Accessory') {{-- UPDATED: Title --}}

@section('content')

{{-- CUSTOM CSS FOR THE BUTTON --}}
<style>
    /* You can make this CSS more specific or use a unique class if needed */
    #submitGeneralAccessoryRequest {
        /* Override Tailwind's bg-purple-600 for a specific shade of purple */
        background-color: rgba(213, 134, 225, 0.92); /* Blue-Violet */
        border: 2px solid rgba(213, 134, 225, 0.92); /* A matching border */
        box-shadow: 0 4px 6px rgba(213, 134, 225, 0.92); /* A subtle purple shadow */
        transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    #submitGeneralAccessoryRequest:hover {
        background-color: #9C3FEF; /* Slightly lighter on hover */
        border-color: #8A2BE2;
        box-shadow: 0 6px 8px rgba(156, 63, 239, 0.4);
    }

    /* Styles for the JS example */
    #submitGeneralAccessoryRequest.clicked {
        color: rgba(213, 134, 225, 0.92); /* Gold text when clicked */
    }
</style>

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Request a New General Accessory</h1> {{-- UPDATED: Title --}}
        <a href="{{ route('user.requests.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to My Requests
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('user.requests.accessory_store_general') }}" method="POST"> {{-- UPDATED: Route --}}
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- NEW: Requested Item Description (replaces Accessory Model dropdown) -->
                <div class="md:col-span-2">
                    <label for="requested_item_description" class="block text-sm font-medium text-gray-700 mb-1">Describe the Accessory You Need *</label>
                    <textarea name="requested_item_description" id="requested_item_description" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('requested_item_description') is-invalid @enderror"
                        rows="5" placeholder="E.g., A wireless mouse, a specific type of keyboard, a headset for calls, etc.">{{ old('requested_item_description') }}</textarea>
                    @error('requested_item_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Needed By Date -->
                <div>
                    <label for="needed_by_date" class="block text-sm font-medium text-gray-700 mb-1">Needed By Date *</label>
                    <input type="date" name="needed_by_date" id="needed_by_date" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('needed_by_date') is-invalid @enderror"
                        value="{{ old('needed_by_date') }}">
                    @error('needed_by_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Justification -->
                <div class="md:col-span-2">
                    <label for="justification" class="block text-sm font-medium text-gray-700 mb-1">Justification *</label>
                    <textarea name="justification" id="justification" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('justification') is-invalid @enderror"
                        rows="5">{{ old('justification') }}</textarea>
                    @error('justification')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('user.requests.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                <button type="submit" id="submitGeneralAccessoryRequest" class="px-4 py-2 text-white rounded-md"> {{-- ADDED ID AND REMOVED DEFAULT TAILWIND BG FOR CUSTOM CSS --}}
                    Submit Request
                </button>
            </div>
        </form>
    </div>
</div>

{{-- CUSTOM JAVASCRIPT FOR THE BUTTON --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const submitButton = document.getElementById('submitGeneralAccessoryRequest');

        if (submitButton) {
            submitButton.addEventListener('click', function() {
                // Example of JS adding a temporary class
                submitButton.classList.add('clicked');
                // You could also disable the button to prevent double clicks during submission
                // this.disabled = true;
                // this.innerText = 'Submitting...';
            });
        }
    });
</script>

@endsection