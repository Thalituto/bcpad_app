<?php

namespace Database\Factories;

use App\Models\GalleryImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryImage>
 */
class GalleryImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => null,
            'image' => 'assetsgallery/images/galleryhome/galpont.jpg',
            'category' => array_rand(GalleryImage::CATEGORIES),
            'position' => 0,
            'is_active' => true,
            'is_featured' => false,
        ];
    }

    /**
     * Indicate that the image is featured on the home page.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
            'description' => fake()->sentence(12),
        ]);
    }

    /**
     * Indicate that the image is hidden from the site.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
