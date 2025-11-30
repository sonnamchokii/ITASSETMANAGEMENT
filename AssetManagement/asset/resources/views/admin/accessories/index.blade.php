@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Accessories</h1>
        
        {{-- UPDATED BUTTON COLOR --}}
        <a href="{{ route('admin.accessories.create') }}" 
           class="text-white px-4 py-2 rounded-md hover:opacity-90 transition-opacity shadow-sm"
           style="background-color: rgba(213, 134, 225, 0.92);">
            + Add New Accessory
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        {{-- WRAPPER FOR TABLE WITH HORIZONTAL SCROLLING --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tag</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Serial</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Model</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned To</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Checkin/Checkout</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($accessories as $accessory)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->name ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->tag ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->serial ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->model?->name ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                {{ $accessory->status === 'Available' ? 'bg-green-100 text-green-800' : ($accessory->status === 'Assigned' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $accessory->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $accessory->assignedTo?->name ?? '—' }}</td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($accessory->status === 'Available')
                                <a href="{{ route('admin.accessories.checkout-form', $accessory) }}" class="bg-pink-600 text-white px-3 py-1 rounded-md hover:bg-pink-700">
                                    Checkout
                                </a>
                            @else
                                <a href="{{ route('admin.accessories.checkin-form', $accessory) }}" class="bg-blue-600 text-white px-3 py-1 rounded-md hover:bg-blue-700">
                                    Checkin
                                </a>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                {{-- View Button (Blue Eye Icon) --}}
                                <a href="{{ route('admin.accessories.show', $accessory) }}"
                                    class="p-2 text-white bg-blue-500 rounded-md hover:bg-blue-600" title="View">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                {{-- Edit Button (Yellow Pencil Icon) --}}
                                <a href="{{ route('admin.accessories.edit', $accessory) }}"
                                    class="p-2 text-white bg-yellow-500 rounded-md hover:bg-yellow-600" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                {{-- Delete Button (Red Trash Icon) --}}
                                <form action="{{ route('admin.accessories.destroy', $accessory) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-2 text-white bg-red-600 rounded-md hover:bg-red-700"
                                            title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this accessory?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">No accessories found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4">
            {{ $accessories->links() }}
        </div>
    </div>
</div>
@endsection