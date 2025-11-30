{{-- resources/views/user/partials/header.blade.php --}}

<style>
    /* Force styles to ensure the header is aligned and matches Sidebar height */
    .user-header {
        background-color: white;
        border-bottom: 1px solid #e5e7eb; /* Light gray border */
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 0;
        z-index: 50;
        width: 100%;
        height: 80px; /* INCREASED from 64px to 80px to match Sidebar Header */
        display: flex;
        align-items: center;
        padding: 0 24px; /* Slightly more padding */
    }

    .header-content {
        max-width: 100%; /* Ensure it spans full width */
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-left {
        display: flex;
        align-items: center;
    }

    .header-logo {
        height: 36px !important; /* Slightly larger logo */
        width: 36px !important;
        object-fit: contain;
        margin-right: 14px;
    }

    .header-title {
        font-size: 1.25rem; /* text-xl */
        font-weight: 700; /* font-bold */
        color: #111827; /* text-gray-900 */
        margin: 0;
        line-height: 1.2;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 16px; /* Increased gap */
    }

    .user-info {
        text-align: right;
        display: none;
    }

    /* Show user info on larger screens */
    @media (min-width: 768px) {
        .user-info {
            display: block;
        }
    }

    .user-name {
        font-size: 0.875rem; /* text-sm */
        font-weight: 600; /* Slightly bolder */
        color: #374151; /* text-gray-700 */
        line-height: 1.2;
    }

    .user-email {
        font-size: 0.75rem; /* text-xs */
        color: #6b7280; /* text-gray-500 */
        margin-top: 2px;
    }

    .custom-user-circle {
        height: 42px; /* Slightly larger circle */
        width: 42px;
        border-radius: 50%;
        background-color: rgba(213, 134, 225, 0.92) !important; /* Requested Purple */
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    
    .profile-image {
        height: 42px;
        width: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e5e7eb;
    }
</style>

<header class="user-header">
    <div class="header-content">
        
        {{-- LEFT SIDE: Logo & Title --}}
        <div class="header-left">
            <img src="{{ asset('image/dit_logo.png') }}" alt="Logo" class="header-logo">
            <h1 class="header-title">
                {{ $header_title ?? 'Welcome, ' . Auth::user()->name }}
            </h1>
        </div>

        {{-- RIGHT SIDE: User Details --}}
        <div class="header-right">
            <div class="user-info">
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-email">{{ Auth::user()->email }}</div>
            </div>

            @if(Auth::user()->profile_photo_path)
                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Profile" class="profile-image">
            @else
                <div class="custom-user-circle">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
            @endif
        </div>

    </div>
</header>