<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class ResetPassword extends Component
{
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function submit()
    {
        $this->email = Session::get('password_reset_email');
        
        $this->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $this->email)->first();

        if ($user != null) {
            $user->password = Hash::make($this->password);
            $user->save();
        }

        Session::forget('password_reset_email');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.reset-password');
    }
}
