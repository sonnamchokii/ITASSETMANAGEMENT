<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-mark class="block h-9 w-auto" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                        {{ __('My Assigned Items') }}
                    </x-nav-link>

                    {{-- Link to the general request form, or catalog if preferred --}}
                    <x-nav-link href="{{ route('user.requests.index') }}" :active="request()->routeIs('user.requests.create_general') || request()->routeIs('user.requests.create') || request()->routeIs('user.requests.index')">