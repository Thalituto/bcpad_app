<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Insère les membres historiques du personnel (sans écraser l'existant).
     */
    public function run(): void
    {
        foreach (Member::DEFAULTS as $member) {
            Member::query()->firstOrCreate(
                ['photo' => $member['photo']],
                [...$member, 'is_active' => true],
            );
        }
    }
}
