<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class ValidRecaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Enviar solicitud a la API de Google reCAPTCHA
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('google.recaptcha.secret_key'),
            'response' => $value,
        ]);

        // Verificar si la validación fue exitosa
        if (!($response->json()['success'] ?? false)) {
            $fail('La verificación de reCAPTCHA falló. Inténtalo nuevamente.');
        }
    }
}
