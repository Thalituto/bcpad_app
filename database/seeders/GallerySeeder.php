<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Insère les photos historiques de la galerie et les mises en avant de l'accueil (sans écraser l'existant).
     */
    public function run(): void
    {
        foreach (GalleryImage::GALLERY_DEFAULTS as $image) {
            GalleryImage::query()->firstOrCreate(
                ['image' => $image['image']],
                [
                    'title' => $image['title'],
                    'description' => $image['description'],
                    'category' => $image['category'],
                    'position' => $image['position'],
                    'is_active' => true,
                    'is_featured' => false,
                ],
            );
        }

        foreach (GalleryImage::HIGHLIGHT_DEFAULTS as $image) {
            $model = GalleryImage::query()->firstOrNew(['image' => $image['image']]);

            if (! $model->exists) {
                $model->fill([
                    'title' => $image['title'],
                    'description' => $image['description'],
                    'category' => $image['category'],
                    'position' => $image['position'],
                    'is_active' => true,
                    'is_featured' => true,
                ])->save();
            }
        }
    }
}
