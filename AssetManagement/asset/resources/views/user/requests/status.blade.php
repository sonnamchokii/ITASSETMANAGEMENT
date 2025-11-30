<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Request Status') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Dialog Box for Successful Request --}}
            @if (session('request_created_successfully'))
                <div id="successDialog" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center">
                    <div class="relative mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                        <div class="mt-3 text-center">
                            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Request Submitted!</h3>
                            <div class="mt-2 px-7 py-3">
                                <p class="text-sm text-gray-500">Your request has been successfully created and is now pending review.</p>
                            </div>
                            <div class="items-center px-4 py-3">
                                <button id="closeSuccessDialog" class="px-4 py-2 bg-green-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-300">
                                    OK
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const successDialog = document.getElementById('successDialog');
                        const closeButton = document.getElementById('closeSuccessDialog');

                        successDialog.style.display = 'flex'; // Use flex to center the dialog

                        closeButton.addEventListener('click', function() {
                            // Redirect to user/requests when OK is clicked
                            window.location.href = "{{ route('user.requests.index') }}";
                        });

                        // Optionally close if clicked outside (and redirect)
                        successDialog.addEventListener('click', function(event) {
                            if (event.target === successDialog) {
                                window.location.href = "{{ route('user.requests.index') }}";
                            }
                        });
                    });
                </script>
            @else
                {{-- Fallback for when no success session is present.
                     This div will still provide a layout for the page. --}}
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border border-purple-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">{{ __('No Immediate Status Update') }}</h3>
                    <div class="text-center p-10 bg-purple-50 rounded-lg border border-purple-100">
                        <p class="mt-2 text-sm font-medium text-gray-900">{{ __('If you just submitted a request, you will see a confirmation dialog.') }}</p>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('Otherwise, you can view all your requests in "View Personal History" or the Asset Request Catalog.') }}
                        </p>
                        <a href="{{ route('user.requests.index') }}" class="mt-4 inline-block px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition">
                            {{ __('Go to Catalog') }}
                        </a>
                        <a href="{{ route('user.history.index') }}" class="mt-4 ml-3 inline-block px-4 py-2 border border-purple-600 text-purple-600 rounded-md hover:bg-purple-50 transition">
                            {{ __('View History') }}
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>