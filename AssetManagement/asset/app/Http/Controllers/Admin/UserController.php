<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Asset;       
use App\Models\Accessory;   
use App\Models\Request as AssetRequest; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; 

class UserController extends Controller
{
    /**
     * Display a listing of the resource (all users).
     */
    public function index()
    {
        // Changed orderBy('name') to latest() so newest users appear first
        $users = User::latest()
                     ->withCount([
                         'assets' => function ($query) { $query->where('status', 'Assigned'); },
                         'accessories' => function ($query) { $query->where('status', 'Assigned'); },
                         'requests' => function ($query) { $query->where('status', 'Pending'); }
                     ])
                     ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', 'string', Rule::in(['admin', 'user'])],
            'phone_number' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
            'receives_email_notifications' => 'boolean', 
            'is_active' => 'boolean',                   
            'profile_photo' => 'nullable|image|max:2048', 
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone_number' => $validated['phone_number'],
            'department' => $validated['department'],
            // Checkbox logic: checks if value exists
            'receives_email_notifications' => $request->has('receives_email_notifications'), 
            'is_active' => $request->has('is_active'),                                      
        ]);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Stores in storage/app/public/profile-photos
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->update(['profile_photo_path' => $path]);
        }

        return redirect()->route('admin.users.index')
                         ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user's details.
     */
    public function show(User $user)
    {
        $user->load('assets', 'accessories', 'requests');

        $assignedAssetsCount = $user->assets()->where('status', 'Assigned')->count();
        $assignedAccessoriesCount = $user->accessories()->where('status', 'Assigned')->count();
        $pendingRequestsCount = $user->requests()->where('status', 'Pending')->count();

        return view('admin.users.show', compact('user', 'assignedAssetsCount', 'assignedAccessoriesCount', 'pendingRequestsCount'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => ['required', 'string', Rule::in(['admin', 'user'])],
            'phone_number' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
            'receives_email_notifications' => 'boolean', 
            'is_active' => 'boolean',                   
            'profile_photo' => 'nullable|image|max:2048', 
            'remove_profile_photo' => 'boolean',          
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'phone_number' => $validated['phone_number'],
            'department' => $validated['department'],
            'receives_email_notifications' => $request->has('receives_email_notifications'),
            'is_active' => $request->has('is_active'),
        ];

        // Handle password update
        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        // Handle profile photo removal
        if ($request->has('remove_profile_photo') && $user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $userData['profile_photo_path'] = null;
        }

        // Handle new profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists and not already marked for removal
            if ($user->profile_photo_path && !$request->has('remove_profile_photo')) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $userData['profile_photo_path'] = $path;
        }

        $user->update($userData);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        if (auth()->user()->id === $user->id) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'You cannot delete your own user account.');
        }

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->assets()->update(['user_id' => null, 'status' => 'Available', 'checked_out_at' => null, 'expected_checkin_date' => null]);
        $user->accessories()->update(['user_id' => null, 'status' => 'Available', 'checked_out_at' => null, 'expected_checkin_date' => null]);
        $user->requests()->update(['status' => 'Cancelled', 'admin_notes' => 'User deleted from system.']);

        $user->delete();
        return redirect()->route('admin.users.index')
                         ->with('success', 'User deleted successfully.');
    }
}