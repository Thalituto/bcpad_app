<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Insère les logos historiques des partenaires (sans écraser l'existant).
     */
    public function run(): void
    {
        foreach (Partner::DEFAULTS as $partner) {
            Partner::query()->firstOrCreate(
                ['logo' => $partner['logo']],
                [...$partner, 'is_active' => true],
            );
        }
    }
}
