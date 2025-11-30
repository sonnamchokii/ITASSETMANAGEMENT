<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class DeleteUserForm extends Component
{
    public $confirmingDeactivation = false;
    public $password = '';

    public function confirmDeactivation()
    {
        $this->resetErrorBag();
        $this->confirmingDeactivation = true;
    }

    public function deactivateUser()
    {
        $user = Auth::user();

        if (! Hash::check($this->password, $user->password)) {
            $this->addError('password', __('This password does not match our records.'));
            return;
        }

        // Instead of deleting, mark as deactivated
        $user->update(['status' => 'deactivated']);

        Auth::logout();

        // Redirect to welcome page or login page after deactivation
        return redirect()->to('/')->with('status', 'Your account has been deactivated.');
    }

    public function render()
    {
        return view('livewire.profile.delete-user-form');
    }
}