<?php

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    /**
     * Insère les vidéos historiques (sans écraser l'existant).
     */
    public function run(): void
    {
        // Insertion de la plus ancienne à la plus récente pour que la plus récente ait le plus grand id.
        foreach (array_reverse(Video::DEFAULTS) as $video) {
            Video::query()->firstOrCreate(
                ['url' => $video['url']],
                ['title' => $video['title']],
            );
        }
    }
}
