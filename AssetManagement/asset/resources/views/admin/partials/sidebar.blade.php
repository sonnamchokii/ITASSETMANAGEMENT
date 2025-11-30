{{-- resources/views/admin/partials/sidebar.blade.php --}}

<style>
    /* ========================================= */
    /*      SIDEBAR COLORS CONFIGURATION         */
    /* ========================================= */
    :root {
        /* Sidebar Background (Requested Purple) */
        --sidebar-bg: rgba(213, 134, 225, 0.92);

        /* Border Line Color (Light semi-transparent white) */
        --sidebar-border: rgba(255, 255, 255, 0.3);
    }

    .custom-sidebar-container {
        /* Apply the requested color */
        background-color: var(--sidebar-bg) !important;
    }

    .custom-sidebar-border-bottom {
        border-bottom: 1px solid var(--sidebar-border) !important;
    }
    
    .custom-sidebar-border-top {
        border-top: 1px solid var(--sidebar-border) !important;
    }

    /* Base Link Style */
    .custom-sidebar-link {
        transition: background-color 0.2s ease-in-out; /* Smooth transition for hover */
        cursor: pointer;
    }

    /* Link Hover Effects - Changes background color on hover */
    .custom-sidebar-link:hover {
        background-color: rgba(0, 0, 0, 0.1) !important; /* Darkens the purple slightly */
    }

    /* Active Link State */
    .custom-sidebar-link.active {
        background-color: rgba(255, 255, 255, 0.25) !important; /* Lighter background for active */
        border-left: 4px solid white !important; 
        color: white !important;
        font-weight: bold;
    }
</style>

<div class="w-64 custom-sidebar-container text-white flex flex-col min-h-screen"> 
    <!-- Sidebar Header -->
    <div class="flex items-center px-6 py-4 custom-sidebar-border-bottom flex-shrink-0">
        <img src="{{ asset('image/dit_logo.png') }}" alt="Admin Logo" class="h-8 w-8 object-contain mr-3">
        <h1 class="text-xl font-bold">Admin Panel</h1>
    </div>

    <!-- Navigation Items with ICONS preserved -->
    <nav class="mt-0 flex-grow">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 text-white custom-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt w-6 text-center mr-3"></i>
            <span class="font-medium">Dashboard</span>
        </a>
        <div class="mt-4 space-y-1">
            <a href="{{ route('admin.assets.index') }}" class="flex items-center px-6 py-3 text-white custom-sidebar-link {{ request()->routeIs('admin.assets.*') ? 'active' : '' }}">
                <i class="fas fa-laptop w-6 text-center mr-3"></i>
                <span class="font-medium">Assets</span>
            </a>
            <a href="{{ route('admin.asset-models.index') }}" class="flex items-center px-6 py-3 text-white custom-sidebar-link {{ request()->routeIs('admin.asset-models.*') ? 'active' : '' }}">
                <i class="fas fa-box-open w-6 text-center mr-3"></i>
                <span class="font-medium">Asset Models</span>
            </a>
            <a href="{{ route('admin.requests.index') }}" class="flex items-center px-6 py-3 text-white custom-sidebar-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
                <i class="fas fa-bell w-6 text-center mr-3"></i>
                <span class="font-medium">Requests</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-6 py-3 text-white custom-sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users w-6 text-center mr-3"></i>
                <span class="font-medium">Users</span>
            </a>
            <a href="{{ route('admin.accessories.index') }}" class="flex items-center px-6 py-3 text-white custom-sidebar-link {{ request()->routeIs('admin.accessories.*') ? 'active' : '' }}">
                <i class="fas fa-keyboard w-6 text-center mr-3"></i>
                <span class="font-medium">Accessories</span>
            </a>
        </div>
    </nav>

    <!-- Logout Form with ICON preserved and HOVER effect applied -->
    <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-4 custom-sidebar-border-top flex-shrink-0">
        @csrf
        <button type="submit" class="flex items-center px-6 py-3 w-full text-white custom-sidebar-link">
            <i class="fas fa-sign-out-alt w-6 text-center mr-3"></i>
            <span class="font-medium">Log Out</span>
        </button>
    </form>
</div>