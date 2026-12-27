<?php

namespace App\Models;

use App\Observers\StaffProfileObserver;
use Database\Factories\StaffProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['designation', 'experience', 'diploma', 'position'])]
#[ObservedBy([StaffProfileObserver::class])]
class StaffProfile extends Model
{
    /** @use HasFactory<StaffProfileFactory> */
    use HasFactory;

    /**
     * Liste historique « personnel clé » (expérience professionnelle et diplôme),
     * utilisée tant que la table est vide.
     *
     * @var array<int, array<string, mixed>>
     */
    public const DEFAULTS = [
        ['designation' => 'Ir. Sylvain TUTONDELE MAHEMA', 'experience' => '27 ans', 'diploma' => 'Ir Ponts et Chaussées & Expert en Ingénierie de Développement Local', 'position' => 1],
        ['designation' => 'Simon NLEMVO NKAMBU', 'experience' => '15 ans', 'diploma' => 'Master 1 développement', 'position' => 2],
        ['designation' => 'TDR Justin MAYEMBA NLANDU', 'experience' => '25 ans', 'diploma' => 'L2 Technique et Sciences de Développement', 'position' => 3],
        ['designation' => 'Ir Vigny MUZANDI LUVINGILA', 'experience' => '20 ans', 'diploma' => 'Architecte', 'position' => 4],
        ['designation' => 'Samson BAYAKIDI BATOMENE', 'experience' => '29 ans', 'diploma' => 'G3 Sciences commerciales', 'position' => 5],
        ['designation' => 'Rose MINA', 'experience' => '10 ans', 'diploma' => 'Logisticienne', 'position' => 6],
        ['designation' => 'Norbert LUNSEVILA MAYENIKINI', 'experience' => '20 ans', 'diploma' => 'L2 Sciences sociales', 'position' => 7],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }

    /**
     * Scope a query to order profiles by display position.
     *
     * @param  Builder<StaffProfile>  $query
     * @return Builder<StaffProfile>
     */
    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }
}
