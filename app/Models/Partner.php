<?php

namespace App\Models;

use App\Observers\PartnerObserver;
use Database\Factories\PartnerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Throwable;

#[Fillable(['name', 'logo', 'url', 'position', 'is_active'])]
#[ObservedBy([PartnerObserver::class])]
class Partner extends Model
{
    /** @use HasFactory<PartnerFactory> */
    use HasFactory;

    /**
     * Logos historiques des partenaires, utilisés tant que la table est vide.
     *
     * @var array<int, array<string, mixed>>
     */
    public const DEFAULTS = [
        ['name' => 'Suède', 'logo' => 'assets/img/logo/suede.jpg', 'position' => 1],
        ['name' => 'CTB', 'logo' => 'assets/img/logo/ctb.jpg', 'position' => 2],
        ['name' => 'Japon', 'logo' => 'assets/img/logo/japon.png', 'position' => 3],
        ['name' => 'BCECO', 'logo' => 'assets/img/logo/bceco.jpg', 'position' => 4],
        ['name' => 'World Bank', 'logo' => 'assets/img/logo/worldbank.png', 'position' => 5],
        ['name' => 'UNDPS', 'logo' => 'assets/img/logo/undps.png', 'position' => 6],
        ['name' => 'FS', 'logo' => 'assets/img/logo/fs.jpg', 'position' => 7],
        ['name' => 'UNICEF', 'logo' => 'assets/img/logo/unicef.jpg', 'position' => 8],
        ['name' => 'USAID', 'logo' => 'assets/img/logo/usaid.png', 'position' => 9],
        ['name' => 'World Vision', 'logo' => 'assets/img/logo/wovision.png', 'position' => 10],
        ['name' => 'ARMO', 'logo' => 'assets/img/logo/armo.png', 'position' => 11],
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
     * Scope a query to only include active partners.
     *
     * @param  Builder<Partner>  $query
     * @return Builder<Partner>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to order partners by display position.
     *
     * @param  Builder<Partner>  $query
     * @return Builder<Partner>
     */
    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    /**
     * Partenaires à afficher sur le site (repli sur la liste historique si la table est vide
     * ou inaccessible).
     *
     * @return Collection<int, Partner>
     */
    public static function visible(): Collection
    {
        try {
            if (static::query()->exists()) {
                return static::query()->active()->ordered()->get();
            }
        } catch (Throwable) {
            // Base indisponible : on affiche la liste historique.
        }

        return collect(self::DEFAULTS)
            ->sortBy('position')
            ->values()
            ->map(static fn (array $attributes): Partner => new Partner([...$attributes, 'is_active' => true]));
    }

    /**
     * URL publique du logo du partenaire.
     */
    public function logoUrl(): string
    {
        return asset(ltrim($this->logo, '/'));
    }
}
