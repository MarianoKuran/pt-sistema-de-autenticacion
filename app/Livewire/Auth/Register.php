<?php

namespace App\Livewire\Auth;

use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\On;
use Livewire\Component;

class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $recaptcha_token = '';

    protected $listeners = ['submitRegister' => 'register'];

    #[On('submitRegister')]
    public function register()
    {
        $formRequest = new RegisterUserRequest();

        $this->resetErrorBag();
        $validator = Validator::make(
            [
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'recaptcha_token' => $this->recaptcha_token,
            ],
            $formRequest->rules()
        );
        
        if ($validator->fails()) {
            $this->setErrorBag($validator->errors());
            return;
        }
        
        $validated = $validator->validated();
        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        $this->dispatch('user-registered', message: 'Cuenta creada exitosamente.');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
