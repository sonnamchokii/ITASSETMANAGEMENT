{{-- resources/views/user/requests/accessory_list.blade.php --}}
@extends('layouts.user')

@section('header_title', 'Request a Specific Accessory')

{{-- IMPORTANT: This entire structure requires Alpine.js to be loaded in layouts/user.blade.php --}}
@section('content')
    {{-- Custom Style for the Submit Button --}}
    <style>
        .btn-custom-purple {
            background-color: rgba(180, 100, 190, 1) !important;
            color: white !important;
        }
        .btn-custom-purple:hover {
            background-color: rgba(160, 90, 170, 1) !important;
        }
    </style>

    <div class="p-6" x-data="{
        showModal: false,
        accessoryData: {
            name: '',
            tag: '',
            serial: '',
            model: '',
            accessory_id: ''
        },
        openRequestForm(accessory) {
            // 1. Populate data fields
            this.accessoryData.name = accessory.name;
            this.accessoryData.tag = accessory.tag;
            this.accessoryData.serial = accessory.serial;
            this.accessoryData.model = accessory.model;
            this.accessoryData.accessory_id = accessory.id;
            // 2. Show the modal
            this.showModal = true;
        }
    }">
        <h1
            class="text-4xl font-extrabold text-gray-900 dark:text-gray-100 mb-10 border-b pb-3 border-gray-200 dark:border-gray-700">
            Request a Specific Accessory
        </h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Accessory Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($accessories as $accessory)
                @php
                    $isAvailable = ($accessory->status === 'Available' && is_null($accessory->user_id));
                    $badgeClass = $isAvailable ? 'bg-green-600' : 'bg-red-600';
                    $badgeText = $isAvailable ? 'Available' : 'Unavailable';
                    $category = $accessory->model->category ?? 'Accessory Item';

                    $cardBorderClass = $isAvailable
                        ? 'border-green-400 hover:shadow-xl hover:border-green-600 hover:scale-[1.01] transition duration-200 cursor-pointer'
                        : 'border-red-400 opacity-90';

                    // Data attributes for Alpine to use when clicking (JSON must be valid)
                    $accessoryJson = json_encode([
                        'id' => $accessory->id,
                        'name' => $accessory->name ?? 'N/A',
                        'tag' => $accessory->tag ?? 'N/A',
                        'serial' => $accessory->serial ?? 'N/A',
                        'model' => $accessory->model->name ?? 'Generic Model'
                    ]);
                @endphp

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex flex-col justify-between border-t-4 {{ $cardBorderClass }}"
                    @if($isAvailable) x-on:click="openRequestForm({{ $accessoryJson }})"
                    @endif>

                    <div class="mb-4">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white leading-snug">
                                {{ $category }}
                            </h3>
                        </div>
                        <hr class="border-gray-100 dark:border-gray-700">
                    </div>

                    <div class="space-y-3 mb-6 flex-grow">
                        <p class="text-sm flex justify-between items-center pb-1">
                            <span class="font-semibold text-gray-600 dark:text-gray-400">Accessory Name:</span>
                            <span
                                class="font-bold text-gray-800 dark:text-gray-200 text-right font-mono">{{ $accessory->name ?? 'N/A' }}</span>
                        </p>

                        <p class="text-sm flex justify-between items-center pb-1">
                            <span class="font-semibold text-gray-600 dark:text-gray-400">Tag:</span>
                            <span
                                class="font-bold text-gray-800 dark:text-gray-200 text-right font-mono">{{ $accessory->tag ?? 'N/A' }}</span>
                        </p>

                        <p class="text-sm flex justify-between items-center pb-1">
                            <span class="font-semibold text-gray-600 dark:text-gray-400">Serial Number:</span>
                            <span
                                class="font-bold text-gray-800 dark:text-gray-200 text-right font-mono">{{ $accessory->serial ?? 'N/A' }}</span>
                        </p>

                        <p class="text-sm pt-2">
                            <span class="font-semibold text-gray-600 dark:text-gray-400 block mb-1">Model:</span>
                            <span
                                class="text-lg font-extrabold text-gray-900 dark:text-gray-100 block">{{ $accessory->model->name ?? 'Generic Model' }}</span>
                        </p>
                    </div>

                    <div class="text-center mb-4 pt-2">
                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Status:
                            <span
                                class="ml-2 font-bold px-3 py-1 rounded-lg text-white tracking-wide shadow-sm {{ $badgeClass }}">
                                {{ $badgeText }}
                            </span>
                        </p>
                    </div>

                    @if(!$isAvailable)
                        <div class="mt-2">
                            <button disabled
                                class="w-full text-white font-semibold py-2 px-4 rounded-lg text-center bg-gray-400 cursor-not-allowed opacity-75">
                                Not Requestable
                            </button>
                        </div>
                    @endif

                </div>
            @empty
                <div
                    class="md:col-span-3 bg-white dark:bg-gray-800 rounded-lg shadow-md p-8 text-center border-2 border-dashed border-gray-300 dark:border-gray-600">
                    <p class="text-xl text-gray-500 dark:text-gray-400">
                        No accessories are currently available for specific requests. You might try a <a
                            href="{{ route('user.requests.accessory_create_general') }}"
                            class="underline text-purple-600 hover:text-purple-800">general accessory request</a>.
                    </p>
                </div>
            @endforelse
        </div>

        {{--
        **********************************************************
        * ACCESSORY REQUEST MODAL FORM (Specific Accessory)
        **********************************************************
        --}}
        <div class="fixed inset-0 z-50 overflow-y-auto" x-show="showModal" x-cloak
            x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            {{-- Background Overlay --}}
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" x-on:click="showModal = false"></div>

            {{-- Modal Panel --}}
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl transform transition-all max-w-2xl w-full"
                    x-show="showModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                    <form action="{{ route('user.requests.store_specific_accessory') }}" method="POST">
                        @csrf
                        <div class="p-6 sm:p-8">
                            {{-- Modal Header --}}
                            <div
                                class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Specific Accessory Request Form
                                </h3>
                                <button type="button" x-on:click="showModal = false"
                                    class="text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            {{-- Form Body --}}
                            <div class="mt-6 space-y-5">

                                {{-- Hidden Accessory ID Field --}}
                                <input type="hidden" name="accessory_id" x-bind:value="accessoryData.accessory_id">

                                {{-- Accessory Name (Read-only) --}}
                                <div>
                                    <label
                                        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Accessory
                                        Name</label>
                                    <input type="text" readonly x-bind:value="accessoryData.name"
                                        class="w-full px-3 py-3 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg border-none focus:ring-0 font-bold">
                                </div>

                                {{-- Tag (Read-only) --}}
                                <div>
                                    <label
                                        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Accessory
                                        Tag</label>
                                    <input type="text" readonly x-bind:value="accessoryData.tag"
                                        class="w-full px-3 py-3 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg border-none focus:ring-0 font-mono font-bold">
                                </div>

                                {{-- Serial Number (Read-only) --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Serial
                                        Number</label>
                                    <input type="text" readonly x-bind:value="accessoryData.serial"
                                        class="w-full px-3 py-3 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg border-none focus:ring-0 font-mono font-bold">
                                </div>

                                {{-- Model (Read-only) --}}
                                <div>
                                    <label
                                        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Model</label>
                                    <input type="text" readonly x-bind:value="accessoryData.model"
                                        class="w-full px-3 py-3 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg border-none focus:ring-0 font-bold">
                                </div>

                                {{-- Justification (Required input) --}}
                                <div class="pt-2">
                                    <label for="justification"
                                        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Justification
                                        *</label>
                                    <textarea name="justification" id="justification" required rows="3"
                                        placeholder="Please provide a reason for this request..."
                                        class="w-full px-3 py-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 placeholder-gray-400 dark:placeholder-gray-500"></textarea>
                                </div>

                                {{-- Needed By Date (Optional but good practice) --}}
                                <div>
                                    <label for="needed_by_date"
                                        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Needed By
                                        Date (Optional)</label>
                                    <input type="date" name="needed_by_date" id="needed_by_date"
                                        class="w-full px-3 py-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            {{-- Modal Footer / Submission Button --}}
                            <div class="mt-8 flex justify-end pt-4 border-t border-gray-100 dark:border-gray-700">
                                {{-- UPDATED BUTTON: Replaced bg-green-600 with custom class --}}
                                <button type="submit"
                                    class="btn-custom-purple px-5 py-2 font-semibold rounded-lg shadow-md transition">
                                    Submit Request
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection