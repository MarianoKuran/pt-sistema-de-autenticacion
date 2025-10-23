<?php

namespace App\Livewire\Auth;

use App\Mail\ResetPasswordCodeMail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class ForgotPassword extends Component
{
    public string $email = '';
    public string $isSended = '';
    public string $code;
    public string $sendedCode = '';

    public function mount()
    {
        $this->isSended = false;
    }

    public function sendResetLink()
    {
        $this->resetErrorBag();

        $this->validate([
            'email' => 'required|email'
        ]);

        $this->sendedCode = Str::upper(Str::random(6));

        Mail::to($this->email)->send(new ResetPasswordCodeMail($this->sendedCode));

        $this->isSended = true;
    }

    public function redirectResetPassword()
    {
        if ($this->sendedCode !== $this->code) {
            $this->dispatch('invalid-code', message: 'Codigo incorreto.');
            return;
        }

        return redirect()->route('password.reset');
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
