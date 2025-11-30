@extends('layouts.user')

@section('header_title', 'Dashboard Overview')

@section('content')

    {{-- Adding a style block here for custom card aesthetics if needed --}}
    <style>
        .dashboard-card {
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }
        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(213, 134, 225, 0.92), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        /* Color overlay on hover for a subtle glow effect */
        .card-assets:hover { border-color: rgba(213, 134, 225, 0.92); } /* Blue-500 */
        .card-accessories:hover { border-color: rgba(213, 134, 225, 0.92); } /* Purple-500 */
        .card-assigned:hover { border-color: rgba(213, 134, 225, 0.92); } /* Green-500 */
        .card-pending:hover { border-color: rgba(213, 134, 225, 0.92); } /* Yellow-500 */
    </style>

    <div class="max-w-7xl mx-auto p-6 lg:p-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 mb-8 border-b border-gray-200 dark:border-gray-700 pb-3">
            My Asset
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Total Assets Card -->
            <div class="dashboard-card card-assets bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-xl p-6 border-t-8 border-blue-500 hover:shadow-lg">
                <p class="text-sm font-semibold text-blue-500 dark:text-blue-400 uppercase tracking-wider">{{ __('Total Assets') }}</p>
                <p class="text-5xl font-extrabold text-gray-900 dark:text-gray-100 mt-3">{{ $totalAssetsCount }}</p>
                <div class="mt-4 text-xs text-gray-400 dark:text-gray-500">Inventory Status</div>
            </div>

            <!-- Total Accessories Card -->
            <div class="dashboard-card card-accessories bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-xl p-6 border-t-8 border-purple-500 hover:shadow-lg">
                <p class="text-sm font-semibold text-purple-500 dark:text-purple-400 uppercase tracking-wider">{{ __('Total Accessories') }}</p>
                <p class="text-5xl font-extrabold text-gray-900 dark:text-gray-100 mt-3">{{ $totalAccessoriesCount }}</p>
                <div class="mt-4 text-xs text-gray-400 dark:text-gray-500">Available Stock</div>
            </div>

            <!-- Assigned Items Card -->
            <div class="dashboard-card card-assigned bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-xl p-6 border-t-8 border-green-500 hover:shadow-lg">
                <p class="text-sm font-semibold text-green-500 dark:text-green-400 uppercase tracking-wider">{{ __('Assigned Items') }}</p>
                <p class="text-5xl font-extrabold text-gray-900 dark:text-gray-100 mt-3">{{ $assignedItemsCount }}</p>
                <div class="mt-4 text-xs text-gray-400 dark:text-gray-500">Currently Checked Out</div>
            </div>

            <!-- Pending Requests Card -->
            <div class="dashboard-card card-pending bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-xl p-6 border-t-8 border-yellow-500 hover:shadow-lg">
                <p class="text-sm font-semibold text-yellow-600 dark:text-yellow-400 uppercase tracking-wider">{{ __('Pending Requests') }}</p>
                <p class="text-5xl font-extrabold text-gray-900 dark:text-gray-100 mt-3">{{ $pendingRequestsCount }}</p>
                <div class="mt-4 text-xs text-gray-400 dark:text-gray-500">Awaiting Approval</div>
            </div>

        </div>
    </div>
@endsection