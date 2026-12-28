<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    /**
     * Message d'échec neutre : ne révèle jamais si l'adresse existe ou si le mot de passe est faux.
     */
    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.email' => 'Adresse e-mail ou mot de passe incorrect.',
        ]);
    }
}
