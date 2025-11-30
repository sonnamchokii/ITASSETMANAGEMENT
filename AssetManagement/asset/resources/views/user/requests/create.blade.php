<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Request Asset:') }} {{ $model->name ?? 'Loading...' }}
        </h2>
    </x-slot>

    {{-- INLINE CSS: All custom styles are placed here --}}
    <style>
        /* Dashboard Background Color (for the entire page behind the modal) */
        /* UPDATED: Background color changed to #f8f8f8 to match the image */
        .dashboard-bg {
            background-color: rgba(200, 146, 231, 1);
            min-height: 100vh; /* Ensure it covers the full viewport height */
        }

        /* NEW: Top Border from Image */
        .page-border-top {
            height: 8px; /* Height of the border */
            background: linear-gradient(to right, #f06292, #9575cd); /* Pink to purple gradient */
            width: 100%;
            position: fixed; /* Keep it at the top */
            top: 0;
            left: 0;
            z-index: 1000; /* Ensure it's on top of other content */
        }

        /* NEW: Bottom Border from Image */
        .page-border-bottom {
            height: 8px; /* Height of the border */
            background: linear-gradient(to right, #90caf9, #b97c92ff); /* Blue to green gradient */
            width: 100%;
            position: fixed; /* Keep it at the bottom */
            bottom: 0;
            left: 0;
            z-index: 1000; /* Ensure it's on top of other content */
        }

        /* Submit Button Colors (from previous code - untouched) */
        .submit-button {
            background-color: rgba(213, 134, 225, 0.92);
            color: #ffffff;
            border: none;
        }

        .submit-button:hover {
            background-color: #b97c92ff;
        }

        .submit-button:active {
            background-color: #b97c92ff;
        }

        .submit-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(213, 134, 225, 0.92);
        }

        /* Cancel & Go to Catalog Link Hover Background Color (from previous code - untouched) */
        .cancel-link {
            transition: background-color 0.15s ease-in-out, padding 0.15s ease-in-out, border-radius 0.15s ease-in-out;
            display: inline-block;
            padding: 0.25rem 0;
            border-radius: 0.25rem;
            color: #6B7280;
        }
        .cancel-link:hover {
            background-color: #e90808ff;
            padding: 0.25rem 0.5rem;
            color: #ffffff;
        }

        /* Item Details Card Custom Colors (from previous code - untouched) */
        .item-details-card {
            border-color: #d8b4fe;
            background-color: #f3e8ff;
        }
        .item-details-card h4 {
            color: #5b21b6;
        }
        .item-details-card p {
            color: #a78bfa;
        }
        .item-details-card .available-stock-badge {
            background-color: #8b5cf6;
            color: #ede9fe;
        }

        /* Specific style for "Back to catalog" button when out of stock (from previous code - untouched) */
        .back-to-catalog-button {
            transition: background-color 0.15s ease-in-out, color 0.15s ease-in-out, border-color 0.15s ease-in-out;
            background-color: transparent;
            color: #8b5cf6;
            border-color: #c4b5fd;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
        }

        .back-to-catalog-button:hover {
            background-color: #e90808ff;
            color: #ffffff;
            border-color: #e90808ff;
        }

        /* NEW: Styles for the "OK" button within the success popup */
        .success-ok-button {
            background-color: rgba(213, 134, 225, 0.92); /* A standard, vibrant green matching the image */
            color: #ffffff; /* White text */
            border: none;
            padding: 0.75rem 1.5rem; /* Equivalent to px-6 py-3 */
            font-size: 1rem; /* text-base */
            font-weight: 500; /* font-medium */
            border-radius: 0.375rem; /* rounded-md */
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); /* shadow-sm */
            transition: background-color 0.15s ease-in-out;
        }

        .success-ok-button:hover {
            background-color: rgba(213, 134, 225, 0.92); /* A slightly darker green on hover */
        }

        .success-ok-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(213, 134, 225, 0.92), 0 0 0 2px rgba(255, 255, 255, 0.5); /* Green ring for focus */
        }
    </style>

    {{-- NEW: Top border div --}}
    <div class="page-border-top"></div>

    <div class="py-12 dashboard-bg"> {{-- Custom class 'dashboard-bg' applied --}}
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            {{-- Success/Error Messages --}}
            @if (session('success'))
                {{-- Conditional display for the success message to show the popup --}}
                <div id="success-popup" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-xl p-8 max-w-sm w-full text-center">
                        <div class="flex justify-center mb-4">
                            <svg class="h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ __('Request Submitted!') }}</h3>
                        <p class="text-gray-600 mb-6">{{ session('success') }}</p>
                        {{-- UPDATED: Added new class 'success-ok-button' for styling --}}
                        <button onclick="document.getElementById('success-popup').style.display='none'"
                                class="success-ok-button">
                            {{ __('OK') }}
                        </button>
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-purple-200">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">

                    {{-- **REMOVED: The entire conditional block for the "BACK" button is gone** --}}
                    <div class="mb-6"></div> {{-- Keeping this for consistent spacing --}}


                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ __('Submit Your Request') }}</h3>
                    <p class="text-gray-600 mb-6">{{ __('Please confirm the item details and provide a reason for your request.') }}</p>

                    @if (isset($model))
                        <!-- Item Details Card -->
                        {{-- ONLY CHANGE: Added custom class 'item-details-card' --}}
                        <div class="item-details-card p-4 rounded-lg mb-8">
                            {{-- ONLY CHANGE: Used custom class for text, removed inline Tailwind purple colors --}}
                            <h4>{{ $model->name }}</h4>
                            <p class="text-sm">{{ $model->manufacturer ?? 'N/A' }} @if($model->category) - {{ $model->category }}@endif</p>
                            <p class="mt-2 text-sm">{{ $model->description ?? 'No description provided.' }}</p>
                            <div class="mt-3">
                                {{-- ONLY CHANGE: Used custom class 'available-stock-badge' --}}
                                <span class="text-xs font-medium px-2 py-1 rounded-full available-stock-badge">Available Stock: {{ $model->available_count ?? 0 }}</span>
                            </div>
                        </div>

                        {{-- Conditional display for the form if available_count is > 0 --}}
                        @if (($model->available_count ?? 0) > 0)
                            <!-- Request Form -->
                            <form method="POST" action="{{ route('user.requests.store') }}">
                                @csrf

                                {{-- Hidden field to pass the asset model ID --}}
                                <input type="hidden" name="asset_model_id" value="{{ $model->id }}">

                                <!-- Needed By Date -->
                                <div class="mt-4">
                                    <x-label for="needed_by_date" value="{{ __('Needed By Date (Optional)') }}" />
                                    <input id="needed_by_date" class="block mt-1 w-full border-gray-300 focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50 rounded-md shadow-sm" type="date" name="needed_by_date" value="{{ old('needed_by_date') }}" />
                                    <x-input-error for="needed_by_date" class="mt-2" />
                                </div>

                                <!-- Justification -->
                                <div class="mt-4">
                                    <x-label for="justification" value="{{ __('Justification / Reason for Request') }}" />
                                    <textarea id="justification" name="justification" rows="4" required class="block mt-1 w-full border-gray-300 focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50 rounded-md shadow-sm">{{ old('justification') }}</textarea>
                                    <x-input-error for="justification" class="mt-2" />
                                </div>

                                <div class="flex items-center justify-end mt-6">
                                    {{-- Custom class 'cancel-link' for hover background --}}
                                    <a href="{{ route('user.requests.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900 cancel-link">
                                        {{ __('Cancel & Go to Catalog') }}
                                    </a>

                                    {{-- Custom class 'submit-button' applied --}}
                                    <x-button class="ms-4 submit-button">
                                        {{ __('Submit Request') }}
                                    </x-button>
                                </div>
                            </form>
                        @else
                            {{-- Message when item is out of stock --}}
                            <div class="text-center p-8 bg-red-50 rounded-lg border border-red-100 mt-8">
                                <p class="text-lg font-semibold text-red-700">{{ __('This asset model is currently out of stock and cannot be requested.') }}</p>
                                <p class="mt-2 text-sm text-red-600">{{ __('Please check back later or request a different asset.') }}</p>
                                <div class="mt-4 flex justify-center space-x-3">
                                    {{-- Only "Back to catalog" here if asset is out of stock --}}
                                    {{-- Changed class to 'back-to-catalog-button' for specific styling --}}
                                    <a href="{{ route('user.requests.index') }}" class="back-to-catalog-button">
                                        {{ __('Back to catalog') }}
                                    </a>
                                </div>
                            </div>
                        @endif
                    @else
                        {{-- Error if model is not set --}}
                        <p class="text-red-500 font-semibold">{{ __('Error: Asset Model not found.') }}</p>
                        <div class="mt-4 flex justify-center">
                             {{-- Only "Back to catalog" here for general error --}}
                             {{-- Changed class to 'back-to-catalog-button' for specific styling --}}
                             <a href="{{ route('user.requests.index') }}" class="back-to-catalog-button">
                                {{ __('Back to catalog') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- NEW: Bottom border div --}}
    <div class="page-border-bottom"></div>

    {{-- Script to handle the success message display, if it's not handled by Livewire/Alpine.js --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const successPopup = document.getElementById('success-popup');
            if (successPopup) {
                // Display the popup if a success session message exists
                successPopup.style.display = 'flex';
            }
        });
    </script>
</x-app-layout>