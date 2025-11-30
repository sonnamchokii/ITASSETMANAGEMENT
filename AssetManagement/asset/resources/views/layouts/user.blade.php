 {{-- resources/views/layouts/user.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $header_title ?? 'User Dashboard' }} - {{ config('app.name', 'AssetPro') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom CSS for User Layout -->
    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f0f2f5;
            height: 100vh; /* CRITICAL: Ensure body takes full viewport height */
            overflow: hidden; /* CRITICAL: Prevent the overall body scrollbar */
        }
        .dark body {
            background-color: #1a202c;
        }

        .dashboard-container {
            display: flex;
            height: 100vh; /* CRITICAL: Container must match body height */
        }

        /* Main Content Area (This holds the Header and the Scrolling Content) */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            border-top: 5px solid #ffccdd; /* Pink top border from image */
        }

        /* Main Content Header/Navbar */
        .main-content-header {
            background-color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
            /* We don't want the header to scroll, so we remove the height from the scrolling area */
            flex-shrink: 0; 
        }
        .dark .main-content-header {
            background-color: #2d3748;
            color: white;
        }
        .main-content-header h2 {
            margin: 0;
            font-size: 1.8em;
            color: #333;
            font-weight: 600;
        }
        .dark .main-content-header h2 {
            color: white;
        }
        .header-actions {
            display: flex;
            align-items: center;
        }
        .theme-toggle-button {
            background: none;
            border: none;
        }
        .theme-toggle-button svg {
            color: #555;
        }
        .dark .theme-toggle-button svg {
            color: #ccc;
        }

        /* Page Content Padding (The actual scrolling area) */
        .main-content > main {
            flex-grow: 1;
            padding: 24px;
            background-color: #f0f2f5;
            
            /* CRITICAL: Enable scrolling only here */
            overflow-y: auto; 
        }
        .dark .main-content > main {
             background-color: #1a202c;
        }
    </style>
</head>
{{-- ADD h-screen and overflow-hidden via Tailwind just to be safe --}}
<body class="font-sans antialiased h-screen overflow-hidden">
    {{-- Ensure the container respects the body height --}}
    <div class="dashboard-container">
        <!-- User Sidebar -->
        @include('user.partials.sidebar')

        <div class="main-content">
            <!-- User Header/Navbar -->
            @include('user.partials.header')

            <!-- Page Content (This is the element that now scrolls) -->
            <main>
                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')

    @livewireScripts

    <script>
        // Theme toggle logic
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

            if(themeToggle) {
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
</body>
</html>