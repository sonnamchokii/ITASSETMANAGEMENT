<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Laravel\Jetstream\Contracts\DeletesUsers;

// This controller remains for Jetstream's default 'profile.destroy' route.
// Custom user profile management (edit, update name/email/password/notifications)
// is handled by User\UserProfileController.php for the custom user UI.
class ProfileController extends Controller
{
    // The default 'profile.show' route from Jetstream still renders a page
    // that uses Livewire components for updating profile. This is kept as a fallback.
    public function edit(Request $request): View
    {
        return view('profile.show', [ // This is Jetstream's default profile view
            'user' => $request->user(),
        ]);
    }

    // The default 'profile.update' route from Jetstream handles profile information.
    // This is distinct from the custom update in UserProfileController.
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    // This handles the permanent deletion of a user account via Jetstream's contract.
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $deleter = app(DeletesUsers::class);
        $deleter->delete($request->user());

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}