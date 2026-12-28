<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Filament\Auth\MultiFactor\MultiFactorChallenge;
use Filament\Facades\Filament;
use Illuminate\Http\Request;

class EnsureAdminHasMultiFactorAuthentication
{
    /**
     * La double authentification (2FA) est obligatoire uniquement pour le super administrateur ;
     * elle est seulement recommandée pour les administrateurs et les modérateurs.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $user = Filament::auth()->user();

        if ($user instanceof User && $user->isSuperAdmin() && ! MultiFactorChallenge::make()->hasEnabledProviders($user)) {
            return redirect()->guest(Filament::getSetUpRequiredMultiFactorAuthenticationUrl());
        }

        return $next($request);
    }
}
