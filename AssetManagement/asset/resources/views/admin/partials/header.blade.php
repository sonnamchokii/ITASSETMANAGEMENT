{{-- resources/views/admin/partials/header.blade.php --}}

<style>
    /* Define the specific purple for the profile circle */
    .custom-user-circle {
        background-color: rgba(213, 134, 225, 0.92) !important;
        color: white;
    }
</style>

<header class="admin-header-fixed bg-white shadow-sm border-b"> 
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center">
                {{-- DIT Logo --}}
                <img src="{{ asset('image/dit_logo.png') }}" alt="Admin Logo" class="h-8 w-8 object-contain mr-3">
                <h1 class="text-xl font-bold text-gray-900">Welcome to Admin panel</h1>
            </div>
            <div class="flex items-center space-x-3">
                <div class="text-right">
                    <div class="font-medium text-gray-700 text-sm">System Admin</div>
                    <div class="text-sm text-gray-500">Administrator</div>
                </div>
                
                {{-- UPDATED: Profile Circle with Custom Color Class --}}
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold custom-user-circle">
                    {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'AD' }}
                </div>
            </div>
        </div>
    </div>
</header>