<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class ForgotPassword extends Component
{
    public string $email = '';
    public string $sendedCode = '';
    public string $code = '';

    public function mount()
    {
        $this->sendedCode = false;
    }

    public function sendResetLink()
    {
        $this->resetErrorBag();

        $this->validate([
            'email' => 'required|email'
        ]);

        $status = Password::sendResetLink(['email' => $this->email]);

        $this->sendedCode = true;
    }

    public function redirectResetPassword()
    {
        if ($this->code === '123456') {
            Session::put('password_reset_email', $this->email);
            return redirect()->route('password.reset');
        } else {
            $this->dispatch('invalid-code', message: 'El código ingresado es incorrecto.');
        }
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
