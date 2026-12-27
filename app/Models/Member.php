<?php

namespace App\Models;

use App\Observers\MemberObserver;
use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'role', 'photo', 'group', 'position', 'is_active'])]
#[ObservedBy([MemberObserver::class])]
class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory;

    public const GROUP_KEY = 'key';

    public const GROUP_POOLS = 'pools';

    /**
     * Membres historiques de la page Personnel, utilisés tant que la table est vide.
     *
     * @var array<int, array<string, mixed>>
     */
    public const DEFAULTS = [
        ['name' => 'Ir. Sylvain TUTONDELE MAHEMA', 'role' => 'Coordinateur', 'photo' => 'assets/img/team/A.jpg', 'group' => self::GROUP_KEY, 'position' => 1],
        ['name' => 'Simon NLEMVO NKAMBU', 'role' => 'Chargé des programmes', 'photo' => 'assets/img/team/B.jpg', 'group' => self::GROUP_KEY, 'position' => 2],
        ['name' => 'TDR Justin MAYEMBA NLANDU', 'role' => 'Chargé d’études et capitalisation', 'photo' => 'assets/img/team/C.jpg', 'group' => self::GROUP_KEY, 'position' => 3],
        ['name' => 'Samson BAYAKIDI BATOMENE', 'role' => 'Responsable Administratif et Financier', 'photo' => 'assets/img/team/E.jpg', 'group' => self::GROUP_KEY, 'position' => 4],
        ['name' => 'Roger MAYANGI MUANDA', 'role' => 'Secrétaire Technique Bureau d’Études', 'photo' => 'assets/img/team/rn.jpg', 'group' => self::GROUP_KEY, 'position' => 5],
        ['name' => 'Flodin BITALA NTONTOLO', 'role' => 'Chef du personnel du BCPAD', 'photo' => 'assets/img/team/G.jpg', 'group' => self::GROUP_KEY, 'position' => 6],
        ['name' => 'Rosalie MINA LUNZAYILADIO', 'role' => 'Logisticienne', 'photo' => 'assets/img/team/F.jpg', 'group' => self::GROUP_KEY, 'position' => 7],
        ['name' => 'Norbert LUNSEVILA MAYENIKINI', 'role' => 'Chef de service Communication et Ressources humaines', 'photo' => 'assets/img/team/H.jpg', 'group' => self::GROUP_KEY, 'position' => 8],
        ['name' => 'William MAZAYAKANA NOTA', 'role' => 'Consultant Auditeur interne', 'photo' => 'assets/img/team/J.jpg', 'group' => self::GROUP_POOLS, 'position' => 1],
        ['name' => 'Ferdinand NZAU MPEZO', 'role' => 'Magasinier du BCPAD', 'photo' => 'assets/img/team/L.jpg', 'group' => self::GROUP_POOLS, 'position' => 2],
        ['name' => 'Abrahama MATONDO', 'role' => 'Logisticien BCPAD ONGD', 'photo' => 'assets/img/team/I.jpg', 'group' => self::GROUP_POOLS, 'position' => 3],
        ['name' => null, 'role' => 'Directeur de l’école populaire de Kasi-PRODAK', 'photo' => 'assets/img/team/K.jpg', 'group' => self::GROUP_POOLS, 'position' => 4],
        ['name' => 'Franck LUKALAKIESE DISWASANI', 'role' => 'Animateur de Pool de Matadi', 'photo' => 'assets/img/team/M.jpg', 'group' => self::GROUP_POOLS, 'position' => 5],
        ['name' => 'Scott LUWAWU NZEZA', 'role' => 'Animatrice, Sous-Pool de Kimpese', 'photo' => 'assets/img/team/N.jpg', 'group' => self::GROUP_POOLS, 'position' => 6],
        ['name' => 'Vital NSIMBA NSUMBU LUTANGU', 'role' => 'Animateur de Pool de Luozi', 'photo' => 'assets/img/team/O.jpg', 'group' => self::GROUP_POOLS, 'position' => 7],
        ['name' => 'Judith MANEKA NZUZI', 'role' => 'Animatrice du Sous-Pool de Sundi-Lutete', 'photo' => 'assets/img/team/P.jpg', 'group' => self::GROUP_POOLS, 'position' => 8],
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
     * Scope a query to only include active members, ordered.
     *
     * @param  Builder<Member>  $query
     * @return Builder<Member>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to order members by display position.
     *
     * @param  Builder<Member>  $query
     * @return Builder<Member>
     */
    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    /**
     * URL publique de la photo du membre.
     */
    public function photoUrl(): string
    {
        return asset(ltrim($this->photo, '/'));
    }
}
