<?php

namespace Database\Seeders;

use App\Models\StaffProfile;
use Illuminate\Database\Seeder;

class StaffProfileSeeder extends Seeder
{
    /**
     * Insère les lignes historiques « personnel clé » (sans écraser l'existant).
     */
    public function run(): void
    {
        foreach (StaffProfile::DEFAULTS as $profile) {
            StaffProfile::query()->firstOrCreate(
                ['designation' => $profile['designation']],
                $profile,
            );
        }
    }
}
