<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Request New Asset (General)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
             {{-- Success/Error Messages --}}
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

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-purple-200">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ __('Submit a General Asset Request') }}</h3>
                    <p class="text-gray-600 mb-6">{{ __('Select an asset type from the list of available items and provide your justification.') }}</p>

                    <form method="POST" action="{{ route('user.requests.store_general') }}">
                        @csrf

                        <!-- Asset Type Dropdown -->
                        <div class="mt-4">
                            <x-label for="asset_model_id" value="{{ __('Asset Type') }}" />
                            <select id="asset_model_id" name="asset_model_id" required
                                    class="block mt-1 w-full border-gray-300 focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50 rounded-md shadow-sm">
                                <option value="">{{ __('Select an asset type') }}</option>
                                @foreach($assetModels as $model)
                                    @if ($model->available_count > 0) {{-- Only show options if available_count is greater than 0 --}}
                                        <option value="{{ $model->id }}" {{ old('asset_model_id') == $model->id ? 'selected' : '' }}>
                                            {{ $model->name }} (Available: {{ $model->available_count }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <x-input-error for="asset_model_id" class="mt-2" />
                            {{-- Added message if no asset models are available to select --}}
                            @if($assetModels->where('available_count', '>', 0)->isEmpty())
                                <p class="mt-2 text-sm text-red-600">{{ __('No asset models are currently available to request.') }}</p>
                            @endif
                        </div>

                         <!-- Needed By Date (Optional) -->
                        <div class="mt-4">
                            <x-label for="needed_by_date" value="{{ __('Needed By Date (Optional)') }}" />
                            {{-- Corrected name attribute: from needed_by_by_date to needed_by_date --}}
                            <input id="needed_by_date" class="block mt-1 w-full border-gray-300 focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50 rounded-md shadow-sm" type="date" name="needed_by_date" value="{{ old('needed_by_date') }}" />
                            <x-input-error for="needed_by_date" class="mt-2" />
                        </div>

                        <!-- Justification -->
                        <div class="mt-4">
                            <x-label for="justification" value="{{ __('Justification') }}" />
                            <textarea id="justification" name="justification" rows="4" required
                                      class="block mt-1 w-full border-gray-300 focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50 rounded-md shadow-sm">{{ old('justification') }}</textarea>
                            <x-input-error for="justification" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('dashboard') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900">
                                {{ __('Cancel') }}
                            </a>

                            {{-- Disable button if no assets are available for request --}}
                            <x-button class="ms-4 bg-purple-600 hover:bg-purple-700"
                                      @if($assetModels->where('available_count', '>', 0)->isEmpty()) disabled @endif>
                                {{ __('Submit Request') }}
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>