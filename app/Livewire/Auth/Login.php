<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;
    public string $errorMessage = '';

    public function login()
    {
        $credentials = $this->validate([
            'email' => ['required', 'email:rfc,dns'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $this->remember)) {
            session()->regenerate();
            return redirect()->intended('/');
        }

        $this->errorMessage = 'Las credenciales no son válidas.';
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
