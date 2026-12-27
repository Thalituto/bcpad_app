<?php

namespace Database\Seeders;

use App\Models\Slide;
use Illuminate\Database\Seeder;

class SlideSeeder extends Seeder
{
    /**
     * Insère les slides historiques de la page d'accueil (sans écraser l'existant).
     */
    public function run(): void
    {
        foreach (Slide::DEFAULTS as $slide) {
            Slide::query()->firstOrCreate(
                ['title' => $slide['title']],
                [...$slide, 'is_active' => true],
            );
        }
    }
}
