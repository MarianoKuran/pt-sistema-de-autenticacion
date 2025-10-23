<?php

namespace App\Livewire\Auth;

use App\Http\Requests\LoginUserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;
    public string $errorMessage = '';
    public string $successMessage = '';

    public function login()
    {
        $formRequest = new LoginUserRequest();
        $this->errorMessage = 'Credenciales incorrectas.';
        $this->successMessage = 'Inicio de sesión exitoso.';
        $this->resetErrorBag();
        $validator = Validator::make(
            [
                'email' => $this->email,
                'password' => $this->password,
            ],
            $formRequest->rules()
        );

        if ($validator->fails()) {
            $this->setErrorBag($validator->errors());
            return;
        }

        $credentials = $validator->validated();

        if (Auth::attempt($credentials, $this->remember)) {
            session()->regenerate();
            $this->dispatch('user-logged-in', message: $this->successMessage);
            return;
        }

        $this->dispatch('login-error', message: $this->errorMessage);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
