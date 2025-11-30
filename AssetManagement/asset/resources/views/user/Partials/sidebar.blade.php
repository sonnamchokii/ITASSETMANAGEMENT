{{-- resources/views/user/partials/sidebar.blade.php --}}
<div class="sidebar-container">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="text-center">
            <!-- <h2 >{{ Auth::user()->name ?? 'User Profile' }}</h2> -->
             <h2>IT ASSET MANAGEMENT</h2>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt w-6 text-center mr-3"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <div class="mt-4 space-y-1">
            <a href="{{ route('user.requests.browse_assets') }}" class="sidebar-link {{ request()->routeIs('user.requests.browse_assets') ? 'active' : '' }}">
                <i class="fas fa-laptop w-6 text-center mr-3"></i>
                <span class="font-medium">Request Specific Asset</span>
            </a>

            <a href="{{ route('user.requests.create_general') }}" class="sidebar-link {{ request()->routeIs('user.requests.create_general') ? 'active' : '' }}">
                <i class="fas fa-box-open w-6 text-center mr-3"></i>
                <span class="font-medium">Request General Asset</span>
            </a>

            <a href="{{ route('user.requests.browse_accessories') }}" class="sidebar-link {{ request()->routeIs('user.requests.browse_accessories') ? 'active' : '' }}">
                <i class="fas fa-keyboard w-6 text-center mr-3"></i>
                <span class="font-medium">Request Specific Accessory</span>
            </a>

            <a href="{{ route('user.requests.accessory_create_general') }}" class="sidebar-link {{ request()->routeIs('user.requests.accessory_create_general') ? 'active' : '' }}">
                <i class="fas fa-mouse w-6 text-center mr-3"></i>
                <span class="font-medium">Request General Accessory</span>
            </a>

            <a href="{{ route('user.assigned_items') }}" class="sidebar-link {{ request()->routeIs('user.assigned_items') ? 'active' : '' }}">
                <i class="fas fa-briefcase w-6 text-center mr-3"></i>
                <span class="font-medium">My Assigned Items</span>
            </a>

            <a href="{{ route('user.history.index') }}" class="sidebar-link {{ request()->routeIs('user.history.index') ? 'active' : '' }}">
                <i class="fas fa-history w-6 text-center mr-3"></i>
                <span class="font-medium">View Personal History</span>
            </a>

            <a href="{{ route('user.profile.edit') }}" class="sidebar-link {{ request()->routeIs('user.profile.edit') ? 'active' : '' }}">
                <i class="fas fa-user-cog w-6 text-center mr-3"></i>
                <span class="font-medium">Profile Settings</span>
            </a>
        </div>
    </nav>

    <!-- Logout Form -->
    <form method="POST" action="{{ route('logout') }}" class="sidebar-logout">
        @csrf
        <button type="submit" class="sidebar-logout-btn">
            <i class="fas fa-sign-out-alt w-6 text-center mr-3"></i>
            <span class="font-medium">Logout</span>
        </button>
    </form>
</div>

<style>
    /* ========================================= */
    /*      SIDEBAR COLORS CONFIGURATION         */
    /* ========================================= */
    :root {
        /* Sidebar Background (Requested Purple) */
        --sidebar-bg: rgba(213, 134, 225, 0.92);

        /* Border Line Color (Light semi-transparent white) */
        --sidebar-border: rgba(255, 255, 255, 0.3);
        
        /* Hover Color (Darkens slightly) */
        --sidebar-hover: rgba(0, 0, 0, 0.1);
        
        /* Active Color (Lightens) */
        --sidebar-active: rgba(255, 255, 255, 0.25);
    }

    .sidebar-container {
        width: 16rem; /* 256px / w-64 */
        /* Applied the requested variable color */
        background-color: var(--sidebar-bg); 
        color: white;
        display: flex;
        flex-direction: column;
        height: 100vh;
        overflow-y: auto;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem 1.5rem;
        /* Updated border to transparent white */
        border-bottom: 1px solid var(--sidebar-border); 
        flex-shrink: 0;
        background-color: transparent; /* Removed dark purple background to blend */
    }

    .sidebar-nav {
        margin-top: 0;
        flex-grow: 1;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        color: white; /* Ensure text is white */
        text-decoration: none;
        transition: background-color 0.2s ease-in-out;
        border-left: 4px solid transparent;
        cursor: pointer;
    }

    /* Updated Hover Effect */
    .sidebar-link:hover {
        background-color: var(--sidebar-hover);
    }

    /* Updated Active Effect */
    .sidebar-link.active {
        background-color: var(--sidebar-active);
        border-left-color: white;
        color: white;
        font-weight: bold;
    }

    .sidebar-logout {
        margin-top: auto;
        padding-top: 1rem;
        /* Updated border to transparent white */
        border-top: 1px solid var(--sidebar-border); 
        flex-shrink: 0;
    }

    .sidebar-logout-btn {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 0.75rem 1.5rem;
        color: white;
        background: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
        text-align: left;
    }

    /* Updated Logout Hover Effect */
    .sidebar-logout-btn:hover {
        background-color: var(--sidebar-hover);
    }
</style>