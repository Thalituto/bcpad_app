<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Visit;
use Illuminate\Http\Request;
use Throwable;

class VisitCounter
{
    private const SESSION_KEY = 'compteur_de_visite';

    /**
     * Nombre de visites affiché dans l'administration : total historique + visites suivies.
     */
    public function current(): int
    {
        return $this->baseline() + $this->tracked();
    }

    /**
     * Total repris de l'ancien site (fichier compteur_visites.txt) avant la migration.
     */
    public function baseline(): int
    {
        return (int) (Setting::get('visits_baseline') ?? 0);
    }

    /**
     * Visites enregistrées depuis la mise en place du suivi en base.
     */
    public function tracked(): int
    {
        try {
            return (int) Visit::query()->sum('count');
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Visites comptées aujourd'hui.
     */
    public function today(): int
    {
        try {
            return (int) (Visit::query()->where('date', today()->toDateString())->value('count') ?? 0);
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Visites des derniers jours (du plus ancien au plus récent), pour le graphique de l'admin.
     *
     * @return array<int, array{date: string, label: string, count: int}>
     */
    public function lastDays(int $days = 7): array
    {
        $days = max(1, $days);
        $start = today()->toImmutable()->subDays($days - 1);

        try {
            $counts = Visit::query()
                ->whereBetween('date', [$start->toDateString(), today()->toDateString()])
                ->pluck('count', 'date')
                ->all();
        } catch (Throwable) {
            $counts = [];
        }

        $result = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->addDays($i);
            $key = $date->toDateString();
            $result[] = [
                'date' => $key,
                'label' => $date->locale('fr')->isoFormat('ddd D'),
                'count' => (int) ($counts[$key] ?? 0),
            ];
        }

        return $result;
    }

    /**
     * Incrémente le compteur une fois par session (comme l'ancien footer).
     */
    public function hit(Request $request): int
    {
        if (! $request->hasSession() || $request->session()->has(self::SESSION_KEY)) {
            return $this->current();
        }

        $request->session()->put(self::SESSION_KEY, 'visite');

        try {
            $visit = Visit::query()->firstOrCreate(
                ['date' => today()->toDateString()],
                ['count' => 0],
            );

            $visit->increment('count');
        } catch (Throwable) {
            // Le suivi des visites ne doit jamais empêcher l'affichage du site.
        }

        return $this->current();
    }
}
