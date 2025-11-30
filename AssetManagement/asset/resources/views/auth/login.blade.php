{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    {{-- Custom CSS for the Purple Login Button --}}
    <style>
        .btn-custom-purple {
            background-color: rgba(213, 134, 225, 0.92) !important; /* Requested Purple */
            color: white !important;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-custom-purple:hover {
            /* Slightly darker purple on hover for effect */
            background-color: rgba(180, 100, 190, 1) !important; 
        }

        .btn-custom-purple:focus {
            ring: 2px solid rgba(213, 134, 225, 0.5);
        }
    </style>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            {{--
                Checks for 'email' in the request (URL parameter)
                before falling back to old('email')
            --}}
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', request('email'))" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            {{-- UPDATED BUTTON: Added 'btn-custom-purple' class --}}
            <x-primary-button class="ms-3 btn-custom-purple">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>