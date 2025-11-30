@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit User: {{ $user->name }}</h1>
        <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Manage Users
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        {{-- IMPORTANT: Add enctype="multipart/form-data" for file uploads --}}
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" name="name" id="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" id="email" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Phone Number --}}
                <div>
                    <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="number" name="phone_number" id="phone_number"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('phone_number') is-invalid @enderror"
                        value="{{ old('phone_number', $user->phone_number) }}" maxlength="8" oninput="this.value=this.value.slice(0,this.maxLength)">
                    @error('phone_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Department (UPDATED TO DROPDOWN) --}}
                <div>
                    <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <select name="department" id="department"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('department') is-invalid @enderror">
                        <option value="" disabled {{ old('department', $user->department) ? '' : 'selected' }}>Select Department</option>
                        
                        <option value="Department of Information Technology" 
                            {{ old('department', $user->department) == 'Department of Information Technology' ? 'selected' : '' }}>
                            Department of Information Technology
                        </option>
                        
                        <option value="Department of Multimedia" 
                            {{ old('department', $user->department) == 'Department of Multimedia' ? 'selected' : '' }}>
                            Department of Multimedia
                        </option>
                        
                        <option value="Department of Mechanical Engineering" 
                            {{ old('department', $user->department) == 'Department of Mechanical Engineering' ? 'selected' : '' }}>
                            Department of Mechanical Engineering
                        </option>
                        
                        <option value="Department of Civil Engineering" 
                            {{ old('department', $user->department) == 'Department of Civil Engineering' ? 'selected' : '' }}>
                            Department of Civil Engineering
                        </option>
                        
                        <option value="Department of Surveying Engineering" 
                            {{ old('department', $user->department) == 'Department of Surveying Engineering' ? 'selected' : '' }}>
                            Department of Surveying Engineering
                        </option>
                        
                        <option value="Department of Electrical Engineering" 
                            {{ old('department', $user->department) == 'Department of Electrical Engineering' ? 'selected' : '' }}>
                            Department of Electrical Engineering
                        </option>
                        
                        <option value="Department of Electronic and Communication Engineering" 
                            {{ old('department', $user->department) == 'Department of Electronic and Communication Engineering' ? 'selected' : '' }}>
                            Department of Electronic and Communication Engineering
                        </option>
                        
                        <option value="Department of Material and Procurement Management" 
                            {{ old('department', $user->department) == 'Department of Material and Procurement Management' ? 'selected' : '' }}>
                            Department of Material and Procurement Management
                        </option>
                    </select>
                    @error('department')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Role --}}
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                    <select name="role" id="role" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('role') is-invalid @enderror">
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Account Status (is_active) --}}
                <div class="flex items-center mt-3">
                     {{-- FIXED: Added value="1" here --}}
                    <input type="checkbox" name="is_active" value="1" id="is_active" class="h-4 w-4 text-purple-600 border-gray-300 rounded" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">Account Active</label>
                    @error('is_active')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Profile Photo Management --}}
                <div class="md:col-span-2 mt-4 border-t pt-4 border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Profile Photo</h3>
                    @if($user->profile_photo_url)
                        <div class="flex items-center space-x-4 mb-4">
                            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}'s photo" class="h-24 w-24 rounded-full object-cover border border-gray-300" id="current-photo-display">
                            <div class="flex items-center">
                                <input type="checkbox" name="remove_profile_photo" id="remove_profile_photo" value="1" class="h-4 w-4 text-red-600 border-gray-300 rounded">
                                <label for="remove_profile_photo" class="ml-2 block text-sm text-gray-900">Remove current photo</label>
                            </div>
                        </div>
                    @else
                        <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm font-bold mb-4 border border-gray-300" id="current-photo-placeholder">
                            No Photo
                        </div>
                    @endif

                    <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-1">Upload New Photo (Optional)</label>
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('profile_photo') is-invalid @enderror">
                    @error('profile_photo')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    {{-- New Photo Preview --}}
                    <div class="mt-2" id="new-photo-preview-container" style="display: none;">
                        <img id="new-photo-preview" class="h-24 w-24 rounded-full object-cover border border-gray-300">
                    </div>
                </div>

                {{-- Password (optional) --}}
                <div class="md:col-span-2 mt-4 border-t pt-4 border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Change Password (Optional)</h3>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" name="password" id="password"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('password') is-invalid @enderror">
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 @error('password_confirmation') is-invalid @enderror">
                    @error('password_confirmation')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
                
                <button type="submit" 
                        class="px-4 py-2 text-white rounded-md hover:opacity-90 transition-opacity shadow-sm"
                        style="background-color: rgba(213, 134, 225, 0.92);">
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- JavaScript for image preview and photo removal logic --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profilePhotoInput = document.getElementById('profile_photo');
        const newPhotoPreviewContainer = document.getElementById('new-photo-preview-container');
        const newPhotoPreview = document.getElementById('new-photo-preview');
        const currentPhotoDisplay = document.getElementById('current-photo-display');
        const currentPhotoPlaceholder = document.getElementById('current-photo-placeholder');
        const removePhotoCheckbox = document.getElementById('remove_profile_photo');

        if (profilePhotoInput) {
            profilePhotoInput.addEventListener('change', function(event) {
                const [file] = event.target.files;
                if (file) {
                    newPhotoPreview.src = URL.createObjectURL(file);
                    newPhotoPreviewContainer.style.display = 'block';

                    if (currentPhotoDisplay) currentPhotoDisplay.style.display = 'none';
                    if (currentPhotoPlaceholder) currentPhotoPlaceholder.style.display = 'none';
                    if (removePhotoCheckbox) removePhotoCheckbox.checked = false;
                } else {
                    newPhotoPreviewContainer.style.display = 'none';
                    newPhotoPreview.src = '';
                    if (currentPhotoDisplay) currentPhotoDisplay.style.display = 'block';
                    else if (currentPhotoPlaceholder) currentPhotoPlaceholder.style.display = 'flex';
                }
            });
        }

        if (removePhotoCheckbox) {
            removePhotoCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    if (currentPhotoDisplay) currentPhotoDisplay.style.opacity = '0.5';
                    if (currentPhotoPlaceholder) currentPhotoPlaceholder.style.opacity = '0.5';
                    if (profilePhotoInput) profilePhotoInput.value = '';
                    newPhotoPreviewContainer.style.display = 'none';
                    newPhotoPreview.src = '';
                } else {
                    if (currentPhotoDisplay) currentPhotoDisplay.style.opacity = '1';
                    if (currentPhotoPlaceholder) currentPhotoPlaceholder.style.opacity = '1';
                }
            });
        }
    });
</script>
@endsection