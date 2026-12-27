<?php

namespace App\Models;

use Database\Factories\SlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'subtitle', 'image', 'position', 'is_active'])]
class Slide extends Model
{
    /** @use HasFactory<SlideFactory> */
    use HasFactory;

    /**
     * Slides historiques utilisés tant que la table est vide.
     *
     * @var array<int, array<string, mixed>>
     */
    public const DEFAULTS = [
        [
            'title' => 'Pont de Luozi',
            'subtitle' => null,
            'image' => 'assets/img/slide/luozi.jpg',
            'position' => 1,
        ],
        [
            'title' => 'BCPAD-CEC',
            'subtitle' => null,
            'image' => 'assets/img/slide/BBCPAD.jpg',
            'position' => 2,
        ],
        [
            'title' => 'Ponts Lubuzi II et Ndundji',
            'subtitle' => null,
            'image' => 'assets/img/slide/ponts.jpg',
            'position' => 3,
        ],
        [
            'title' => 'Écoles',
            'subtitle' => 'Construit par le BCPAD',
            'image' => 'assets/img/slide/Ecoles.jpg',
            'position' => 4,
        ],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }

    /**
     * Scope a query to only include active slides, ordered.
     *
     * @param  Builder<Slide>  $query
     * @return Builder<Slide>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('position')->orderBy('id');
    }

    /**
     * URL publique de l'image du slide.
     */
    public function imageUrl(): string
    {
        return asset(ltrim($this->image, '/'));
    }
}
