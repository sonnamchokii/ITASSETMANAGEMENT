<x-app-layout>
    <div class="dashboard-container">
        <!-- Sidebar -->
        {{-- You might extract this sidebar into a partial like _sidebar.blade.php
             and include it here and in your dashboard.blade.php to avoid duplication. --}}
        <div class="sidebar">
            <div class="sidebar-header">
                <img src="https://img.icons8.com/ios-filled/50/ffffff/laptop.png" alt="Asset Manager Icon">
                <h2>Asset Manager</h2>
            </div>

            <div class="sidebar-user">
                <div class="avatar">{{ mb_substr(Auth::user()->name, 0, 2) ?? 'SC' }}</div>
                <div class="sidebar-user-info">
                    <p class="font-bold">{{ Auth::user()->name ?? 'Sonam Choki' }}</p>
                    <p class="text-xs opacity-80">{{ Auth::user()->role ?? 'IT Staff' }}</p>
                </div>
            </div>

            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6m-6 0v-4a1 1 0 011-1h2a1 1 0 011 1v4m-6-10H5a1 1 0 00-1 1v7h16v-7a1 1 0 00-1-1h-2"></path></svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.requests.index') }}" class="{{ request()->routeIs('user.requests.index') || request()->routeIs('user.requests.create') || request()->routeIs('user.requests.create_general') || request()->routeIs('user.requests.status') ? 'active' : '' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Request New Asset
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.assigned_items') }}" class="{{ request()->routeIs('user.assigned_items') ? 'active' : '' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            My Assigned Items
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user.history.index') }}" class="{{ request()->routeIs('user.history.index') ? 'active' : '' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            View Personal History
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') || request()->routeIs('profile.password.update') || request()->routeIs('profile.notification-preferences.update') || request()->routeIs('profile.destroy') ? 'active' : '' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Profile
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Logout Form -->
            <form method="POST" action="{{ route('logout') }}" class="sidebar-logout-form">
                @csrf
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); this.closest('form').submit();"
                   class="sidebar-logout-link">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Log Out
                </a>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <header class="main-content-header">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight var-text-color">
                    {{ __('Profile Settings') }}
                </h2>
                <div class="header-actions">
                    {{-- Theme Toggle --}}
                    <button id="theme-toggle" class="theme-toggle-button mr-4 p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors duration-200">
                        {{-- Sun icon for light mode, Moon icon for dark mode --}}
                        <svg class="w-6 h-6 text-gray-500 var-text-color-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path id="theme-icon-sun" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h1M3 12H2m15.325-4.325l.707-.707M6.025 18.025l-.707-.707M18.025 18.025l.707.707M6.025 6.025l-.707-.707M12 6a6 6 0 100 12 6 6 0 000-12z"></path>
                            <path id="theme-icon-moon" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>
                    {{-- Notifications icon --}}
                    <div class="relative">
                        <svg class="w-6 h-6 text-gray-500 var-text-color-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-3 3H9a3 3 0 01-3-3v-1m6-10V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-3 3H9a3 3 0 01-3-3v-1"></path></svg>
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">3</span>
                    </div>
                </div>
            </header>

            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6 var-bg-card var-border-card">
                        <h3 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 var-text-color">{{ __('Profile Settings') }}</h3>

                        <!-- Profile Information -->
                        <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                            <h4 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">{{ __('Personal Information') }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-600 dark:text-gray-400 font-medium">{{ __('Name:') }}</p>
                                    <p class="text-gray-900 dark:text-gray-100 text-lg">{{ Auth::user()->name }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 dark:text-gray-400 font-medium">{{ __('Email:') }}</p>
                                    <p class="text-gray-900 dark:text-gray-100 text-lg">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-end">
                                <!-- This button could lead to a modal or a more complex form for editing name/email -->
                                <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    {{ __('Edit Profile (Name/Email)') }}
                                </a>
                            </div>
                        </div>

                        <!-- Update Password -->
                        <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                            <h4 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">{{ __('Change Password') }}</h4>
                            <form method="POST" action="{{ route('profile.password.update') }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label for="current_password" class="block font-medium text-sm text-gray-700 dark:text-gray-300">{{ __('Old Password') }}</label>
                                    <input id="current_password" type="password" name="current_password" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required autocomplete="current-password">
                                    @error('current_password', 'updatePassword') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="block font-medium text-sm text-gray-700 dark:text-gray-300">{{ __('New Password') }}</label>
                                    <input id="password" type="password" name="password" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required autocomplete="new-password">
                                    @error('password', 'updatePassword') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div class="mb-6">
                                    <label for="password_confirmation" class="block font-medium text-sm text-gray-700 dark:text-gray-300">{{ __('Confirm New Password') }}</label>
                                    <input id="password_confirmation" type="password" name="password_confirmation" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required autocomplete="new-password">
                                    @error('password_confirmation', 'updatePassword') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div class="flex items-center justify-end">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        {{ __('Update Password') }}
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Notification Preferences -->
                        <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                            <h4 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">{{ __('Notification Preferences') }}</h4>
                            <form action="{{ route('profile.notification-preferences.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="flex items-center">
                                    <input type="checkbox" id="email_notifications" name="email_notifications" class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" {{ Auth::user()->receives_email_notifications ? 'checked' : '' }}>
                                    <label for="email_notifications" class="ml-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Receive email notifications') }}</label>
                                </div>
                                <div class="mt-6 flex justify-end">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        {{ __('Save Preferences') }}
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Delete Account -->
                        <div class="p-6 bg-red-50 dark:bg-red-900 rounded-lg border border-red-200 dark:border-red-700">
                            <h4 class="text-xl font-semibold mb-4 text-red-700 dark:text-red-100">{{ __('Delete Account') }}</h4>
                            <p class="text-sm text-red-600 dark:text-red-300 mb-4">
                                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                            </p>
                            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5">
                                @csrf
                                @method('DELETE')

                                <div class="mb-4">
                                    <label for="password_delete" class="sr-only">{{ __('Password') }}</label>
                                    <input id="password_delete" type="password" name="password" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 focus:border-red-300 focus:ring focus:ring-red-200 focus:ring-opacity-50" placeholder="{{ __('Password') }}" required autocomplete="current-password">
                                    @error('password', 'deleteUser') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        {{ __('Delete Account') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Theme toggle logic - Keep this in your x-app-layout or a central script file
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggle = document.getElementById('theme-toggle');
            const html = document.documentElement;
            const sunIcon = document.getElementById('theme-icon-sun');
            const moonIcon = document.getElementById('theme-icon-moon');

            function setTheme(theme) {
                if (theme === 'dark') {
                    html.classList.add('dark');
                    moonIcon.classList.remove('hidden');
                    sunIcon.classList.add('hidden');
                    localStorage.setItem('theme', 'dark');
                } else {
                    html.classList.remove('dark');
                    sunIcon.classList.remove('hidden');
                    moonIcon.classList.add('hidden');
                    localStorage.setItem('theme', 'light');
                }
            }

            const savedTheme = localStorage.getItem('theme');
            if (savedTheme) {
                setTheme(savedTheme);
            } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                setTheme('dark');
            } else {
                setTheme('light');
            }

            if(themeToggle) { // Check if the toggle button exists before adding listener
                themeToggle.addEventListener('click', () => {
                    if (html.classList.contains('dark')) {
                        setTheme('light');
                    } else {
                        setTheme('dark');
                    }
                });
            }
        });
    </script>

    <style>
        /* CSS Variables for theming */
        :root {
            --bg-color-light: #f7fafc; /* Tailwind gray-50 */
            --bg-color-dark: #1a202c; /* Tailwind gray-900 */
            --sidebar-bg-color-light: #5A67D8; /* Tailwind indigo-700 */
            --sidebar-bg-color-dark: #313a48; /* Darker custom shade */
            --sidebar-hover-light: #434190;
            --sidebar-hover-dark: #4a5568;
            --sidebar-active-light: #8B5CF6; /* Tailwind purple-500 */
            --sidebar-active-dark: #6b46c1; /* Darker purple */
            --main-header-bg-light: white;
            --main-header-bg-dark: #2d3748; /* Tailwind gray-800 */
            --border-color-light: #e2e8f0; /* Tailwind gray-200 */
            --border-color-dark: #4a5568; /* Tailwind gray-600 */
            --text-color-light: #1a202c; /* Tailwind gray-900 */
            --text-color-dark: #f7fafc; /* Tailwind gray-50 */
            --text-color-light-soft: #4a5568; /* Tailwind gray-700 */
            --text-color-dark-soft: #cbd5e0; /* Tailwind gray-300 */
            --card-bg-light: white;
            --card-bg-dark: #2d3748; /* Tailwind gray-800 */
            --card-border-light: #cbd5e0; /* Tailwind gray-300 */
            --card-border-dark: #4a5568; /* Tailwind gray-600 */
            --input-bg-light: white;
            --input-bg-dark: #2d3748;
            --input-border-light: #d2d6dc; /* Tailwind gray-300 */
            --input-border-dark: #4a5568;
        }

        /* Apply theme colors */
        .dashboard-container {
            background-color: var(--bg-color-light);
            color: var(--text-color-light);
        }
        .dark .dashboard-container {
            background-color: var(--bg-color-dark);
            color: var(--text-color-dark);
        }

        .sidebar {
            background-color: var(--sidebar-bg-color-light);
        }
        .dark .sidebar {
            background-color: var(--sidebar-bg-color-dark);
        }

        .sidebar-header h2 {
            color: white; /* Always white for sidebar header */
        }
        .sidebar-user-info p {
            color: white; /* Always white for sidebar user info */
        }
        .sidebar-nav a {
            color: white; /* Always white for sidebar nav links */
        }
        .sidebar-nav a:hover {
            background-color: var(--sidebar-hover-light);
        }
        .dark .sidebar-nav a:hover {
            background-color: var(--sidebar-hover-dark);
        }
        .sidebar-nav a.active {
            background-color: var(--sidebar-active-light);
        }
        .dark .sidebar-nav a.active {
            background-color: var(--sidebar-active-dark);
        }

        .main-content-header {
            background-color: var(--main-header-bg-light);
            border-bottom-color: var(--border-color-light);
        }
        .dark .main-content-header {
            background-color: var(--main-header-bg-dark);
            border-bottom-color: var(--border-color-dark);
        }
        .main-content-header h2 {
            color: var(--text-color-light);
        }
        .dark .main