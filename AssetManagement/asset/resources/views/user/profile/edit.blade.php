{{-- resources/views/user/profile/edit.blade.php --}}
@extends('layouts.user')

@section('header_title', 'My Profile Settings')

@section('content')
    <style>
        /* Custom Purple Button Style */
        .btn-custom-purple {
            background-color: rgba(180, 100, 190, 1) !important;
            color: white !important;
        }
        
        /* Slightly darker purple for hover effect */
        .btn-custom-purple:hover {
            background-color: rgba(160, 90, 170, 1) !important; 
        }

        /* Focus ring color adjustment */
        .btn-custom-purple:focus {
            ring-color: rgba(180, 100, 190, 0.5);
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">{{ __('Profile Settings') }}</h3>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Profile Picture -->
                <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <h4 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">{{ __('Profile Picture') }}</h4>

                    <div class="flex flex-col items-center space-y-4">
                        <!-- Current Profile Picture - Smaller Circle -->
                        <div class="relative">
                            @if(Auth::user()->profile_photo_path)
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Profile Picture"
                                    style="height: 150px; width:150px"
                                    class="w-24 rounded-full object-cover border-4 border-indigo-500 shadow-lg">

                            @else
                                <div
                                    class="w-24 h-24 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center border-4 border-indigo-500 shadow-lg">
                                    <span
                                        class="text-3xl font-bold text-white">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Upload Form -->
                        <div class="w-full max-w-md">
                            <form method="POST" action="{{ route('user.profile.picture.update') }}"
                                enctype="multipart/form-data" id="uploadForm">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label for="profile_picture"
                                        class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-2 text-center">
                                        {{ __('Upload New Picture') }}
                                    </label>
                                    <input id="profile_picture" type="file" name="profile_picture" accept="image/*" style="border: 1px solid black;
                                        width: 20vw;
                                        text-align: center;
                                        align-items: center;
                                        margin: auto;
                                        border-radius: 10px;" class="block w-full text-sm text-gray-500 dark:text-gray-400
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-md file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-indigo-50 file:text-indigo-700
                                        hover:file:bg-indigo-100
                                        dark:file:bg-gray-600 dark:file:text-gray-200
                                        cursor-pointer" onchange="previewImage(event)">

                                    @error('profile_picture')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400 text-center">
                                        JPG, PNG, GIF up to 2MB
                                    </p>
                                </div>

                                <!-- Image Preview -->
                                <div id="imagePreview" class="hidden mb-4 flex justify-center">
                                    <div class="text-center">
                                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">Preview:</p>
                                        <img id="preview" src="" alt="Preview"
                                            class="w-20 h-20 rounded-full object-cover border-2 border-indigo-500 mx-auto">
                                    </div>
                                </div>

                                <div class="flex justify-center">
                                    {{-- UPDATED BUTTON: Added btn-custom-purple class --}}
                                    <button type="submit"
                                        class="btn-custom-purple inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        {{ __('Upload Picture') }}
                                    </button>
                                </div>
                            </form>

                            <!-- Separate Remove Picture Button -->
                            @if(Auth::user()->profile_photo_path)
                                <form method="POST" action="{{ route('user.profile.picture.delete') }}" class="mt-3"
                                    id="removeForm">
                                    @csrf
                                    @method('DELETE')
                                    <div class="flex justify-center">
                                        <button type="submit"
                                            onclick="return confirm('Are you sure you want to remove your profile picture?')"
                                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            {{ __('Remove Picture') }}
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Profile Information (Name & Email) -->
                <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <h4 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">{{ __('Personal Information') }}
                    </h4>
                    <form method="POST" action="{{ route('user.profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name"
                                    class="block font-medium text-sm text-gray-700 dark:text-gray-300">{{ __('Name') }}</label>
                                <input id="name" type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                    required autofocus autocomplete="name">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="email"
                                    class="block font-medium text-sm text-gray-700 dark:text-gray-300">{{ __('Email') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                    required autocomplete="username">
                                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end">
                            {{-- UPDATED BUTTON: Added btn-custom-purple class --}}
                            <button type="submit"
                                class="btn-custom-purple inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Save Profile') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Update Password -->
                <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <h4 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">{{ __('Change Password') }}</h4>
                    <form method="POST" action="{{ route('user.profile.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="current_password"
                                class="block font-medium text-sm text-gray-700 dark:text-gray-300">{{ __('Old Password') }}</label>
                            <input id="current_password" type="password" name="current_password"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                required autocomplete="current-password">
                            @error('current_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password"
                                class="block font-medium text-sm text-gray-700 dark:text-gray-300">{{ __('New Password') }}</label>
                            <input id="password" type="password" name="password"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                required autocomplete="new-password">
                            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-6">
                            <label for="password_confirmation"
                                class="block font-medium text-sm text-gray-700 dark:text-gray-300">{{ __('Confirm New Password') }}</label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                required autocomplete="new-password">
                            @error('password_confirmation') <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end">
                            {{-- UPDATED BUTTON: Added btn-custom-purple class --}}
                            <button type="submit"
                                class="btn-custom-purple inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Update Password') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Notification Preferences -->
                <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <h4 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">
                        {{ __('Notification Preferences') }}
                    </h4>
                    <form action="{{ route('user.profile.notification-preferences.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center">
                            <input type="checkbox" id="email_notifications" name="email_notifications"
                                class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                {{ Auth::user()->receives_email_notifications ? 'checked' : '' }}>
                            <label for="email_notifications"
                                class="ml-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Receive email notifications') }}</label>
                        </div>
                        <div class="mt-6 flex justify-end">
                            {{-- UPDATED BUTTON: Added btn-custom-purple class --}}
                            <button type="submit"
                                class="btn-custom-purple inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Save Preferences') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Deactivate Account -->
                <div class="p-6 bg-red-50 dark:bg-red-900 rounded-lg border border-red-200 dark:border-red-700">
                    <h4 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">{{ __('Deactivate Account') }}
                    </h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                        Once your account is deleted, all of its resources and data will be permanently deleted.
                    </p>
                    <form method="POST" action="{{ route('profile.destroy') }}"
                        onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Delete Account') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
            }
        }
    </script>
@endsection