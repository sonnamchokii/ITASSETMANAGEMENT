{{-- resources/views/user/assigned_items/index.blade.php --}}
@extends('layouts.user') {{-- Assuming your user layout is 'layouts.user' --}}

@section('header_title', 'My Assigned Items')

@section('content')
<div class="max-w-7xl mx-auto p-6 lg:p-8">
    <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 mb-8 border-b border-gray-200 dark:border-gray-700 pb-3">
        My Assigned Items
    </h1>

    @if($assignedItems->isEmpty())
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">You currently have no assets or accessories assigned to you.</span>
            <p class="text-sm mt-2">To request an item, visit the <a href="{{ route('user.requests.browse_assets') }}" class="font-semibold underline hover:text-blue-800">Request Specific Asset</a> or <a href="{{ route('user.requests.create_general') }}" class="font-semibold underline hover:text-blue-800">Request General Asset</a> or <a href="{{ route('user.requests.accessory_create_general') }}" class="font-semibold underline hover:text-blue-800">Request General Accessory</a> or <a href="{{ route('user.requests.browse_accessories') }}" class="font-semibold underline hover:text-blue-800">Request Specific Accessory</a> pages.</p>
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Model</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Identifier</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Assigned On</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Expected Return</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($assignedItems as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200">
                                @if($item instanceof \App\Models\Asset)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100">Asset</span>
                                @elseif($item instanceof \App\Models\Accessory)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-800 dark:text-purple-100">Accessory</span>
                                @else
                                    Unknown
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                {{ $item->model->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                @if($item instanceof \App\Models\Asset)
                                    {{ $item->asset_tag }} (Serial: {{ $item->serial }})
                                @elseif($item instanceof \App\Models\Accessory)
                                    {{ $item->name }} (Tag: {{ $item->tag ?? 'N/A' }})
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $item->checked_out_at?->format('Y-m-d') ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $item->expected_checkin_date?->format('Y-m-d') ?? 'No specific date' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    {{ $item->status === 'Assigned' ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection