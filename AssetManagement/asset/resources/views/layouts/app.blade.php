{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full"> {{-- Ensure HTML is full height --}}
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind + Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6c5ce7;
            --primary-dark: #5649c0;
            --secondary: #a29bfe;
            --light: #f8f9fa;
            --dark: #2d3436;
            --gray: #636e72;
            --light-gray: #dfe6e9;
            --success: #00b894;
            --warning: #fdcb6e;
            --danger: #e17055;
        }
        body {
            background-color: #f5f6fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* Body also needs to be full height for layout to work */
            /* No overflow:hidden here, let specific elements manage scrolling */
        }
        /* Custom styles for the fixed sidebar/header, scrolling content layout */
        .admin-sidebar-layout {
            display: flex;
            min-height: 100vh; /* Ensures the whole layout takes full viewport height */
        }
        .admin-sidebar-fixed {
            flex-shrink: 0; /* Sidebar won't shrink */
            height: 100vh; /* Sidebar takes full viewport height */
            overflow-y: auto; /* Sidebar content scrolls internally */
        }
        .admin-main-content-area {
            flex-grow: 1; /* Main content area takes remaining horizontal space */
            display: flex;
            flex-direction: column; /* Stacks header and main content vertically */
            min-width: 0; /* Prevents overflow issues with wide content */
            height: 100vh; /* Ensures this panel takes full height to allow internal scrolling */
        }
        .admin-header-fixed {
            flex-shrink: 0; /* Header won't shrink */
        }
        .admin-main-scrollable-content {
            flex-grow: 1; /* Main content area grows to fill remaining vertical space */
            overflow-y: auto; /* Main content area scrolls vertically */
            overflow-x: auto; /* Main content area scrolls horizontally */
            min-width: 0; /* Crucial for horizontal scrolling inside flex items */
            /* The padding is applied here directly */
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased h-full"> {{-- Body also needs h-full --}}

    @if(auth()->check() && request()->routeIs('admin.*'))
        {{-- ADMIN LAYOUT STRUCTURE --}}
        <div class="admin-sidebar-layout">
            {{-- Admin Sidebar --}}
            <div class="admin-sidebar-fixed w-64 bg-gradient-to-b from-purple-600 to-purple-700 text-white flex flex-col">
                @include('admin.partials.sidebar')
            </div>

            {{-- Admin Main Content Area (Header + Scrollable Main) --}}
            <div class="admin-main-content-area">
                {{-- Admin Header --}}
                @include('admin.partials.header')

                {{-- Scrollable Page Content Area --}}
                <main class="admin-main-scrollable-content p-6 md:p-8">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        {{-- DEFAULT USER/GUEST LAYOUT (assuming it's a simpler full-page scroll) --}}
        <div class="min-h-screen flex flex-col">
            {{-- Default Header for User Panel if exists --}}
            @if(auth()->check() && request()->routeIs('user.*'))
                @include('user.partials.header') {{-- Assuming a user header exists --}}
            @endif

            <main class="flex-1 p-6 md:p-8">
                @yield('content')
            </main>
            {{-- Default Sidebar for User Panel if exists --}}
            @if(auth()->check() && request()->routeIs('user.*'))
                {{-- If user sidebar is meant to be here, manage its layout --}}
            @endif
        </div>
    @endif

</body>
</html>