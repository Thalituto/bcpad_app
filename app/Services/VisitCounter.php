<?php

namespace App\Services;

use Illuminate\Http\Request;

class VisitCounter
{
    private const SESSION_KEY = 'compteur_de_visite';

    /**
     * Nombre de visites, incrémenté une fois par session (comme l'ancien footer).
     */
    public function count(Request $request): int
    {
        $path = storage_path('app/compteur_visites.txt');
        $count = is_file($path) ? (int) trim((string) file_get_contents($path)) : 0;

        if (! $request->hasSession()) {
            return $count;
        }

        if (! $request->session()->has(self::SESSION_KEY)) {
            $request->session()->put(self::SESSION_KEY, 'visite');
            $count++;
            file_put_contents($path, (string) $count, LOCK_EX);
        }

        return $count;
    }
}
