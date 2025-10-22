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

    public function login()
    {
        $formRequest = new LoginUserRequest();
        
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
            return redirect()->intended('/dashboard');
        }

        $this->errorMessage = 'Las credenciales no son válidas.';
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
