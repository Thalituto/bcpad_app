<?php

namespace App\Services;

use Illuminate\Http\Request;

class VisitCounter
{
    private const SESSION_KEY = 'compteur_de_visite';

    /**
     * Nombre de visites enregistré (lecture seule).
     */
    public function current(): int
    {
        $path = storage_path('app/compteur_visites.txt');

        return is_file($path) ? (int) trim((string) file_get_contents($path)) : 0;
    }

    /**
     * Incrémente le compteur une fois par session (comme l'ancien footer).
     */
    public function hit(Request $request): int
    {
        $count = $this->current();

        if (! $request->hasSession()) {
            return $count;
        }

        if (! $request->session()->has(self::SESSION_KEY)) {
            $request->session()->put(self::SESSION_KEY, 'visite');
            $count++;
            file_put_contents(storage_path('app/compteur_visites.txt'), (string) $count, LOCK_EX);
        }

        return $count;
    }
}
