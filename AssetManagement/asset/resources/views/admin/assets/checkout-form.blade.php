@extends('layouts.app')

@section('content')
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Checkout Asset: {{ $asset->asset_tag }}</h1>
            <a href="{{ route('admin.assets.index') }}" class="text-gray-600 hover:text-gray-900">
                ← Back to Assets
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.assets.checkout', $asset) }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Model -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Model</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $asset->model?->name ?? '—' }}</p>
                    </div>

                    <!-- Asset Name (optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Asset Name</label>
                        <input type="text" name="asset_name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                            value="{{ old('asset_name') }}">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="Assigned" selected>Assigned</option>
                            <option value="Available">Available</option>
                            <option value="In Repair">In Repair</option>
                            <option value="Lost">Lost</option>
                        </select>
                    </div>

                    <!-- Checkout to: User Tab -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Checkout to</label>
                        <div class="flex space-x-2 mb-2">
                            <button type="button" class="px-4 py-2 bg-gray-200 rounded-md active:bg-blue-100"
                                onclick="switchTab('user')">User</button>
                            <!-- <button type="button" class="px-4 py-2 bg-gray-200 rounded-md" onclick="switchTab('asset')">Asset</button>
                            <button type="button" class="px-4 py-2 bg-gray-200 rounded-md" onclick="switchTab('location')">Location</button> -->
                        </div>
                    </div>

                    <!-- User Selection -->
                    <div id="user-tab" class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">User</label>
                        <select name="user_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">— Select a User —</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Checkout Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Checkout Date</label>
                        <input type="date" name="checked_out_at" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                            value="{{ old('checked_out_at', now()->format('Y-m-d')) }}">
                    </div>

                    <!-- Expected Checkin Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Expected Checkin Date</label>
                        <input type="date" name="expected_checkin_date"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                            value="{{ old('expected_checkin_date') }}">
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea name="notes"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                            rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Info Box -->
                    <!-- <div class="md:col-span-2 bg-cyan-100 p-4 rounded-md">
                        <ul class="list-disc list-inside text-sm text-cyan-800">
                            <li>This user will be emailed with a link to confirm acceptance of this item.</li>
                            <li>This user will be emailed a copy of the EULA.</li>
                        </ul>
                    </div> -->
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('admin.assets.index') }}"
                        class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        ✓ Checkout
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            document.getElementById('user-tab').style.display = tab === 'user' ? 'block' : 'none';
            // Add logic for asset/location tabs if needed later
        }
    </script>
@endsection