<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\StaffProfile;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Personnel clé du BCPAD (/personnel).
     */
    public function key(): View
    {
        return view('pages.personelbcpad', [
            'page' => 'personelbcpad',
            'members' => $this->members(Member::GROUP_KEY),
            'profiles' => $this->profiles(),
        ]);
    }

    /**
     * Personnel des pools et services (/personnel-b).
     */
    public function pools(): View
    {
        return view('pages.personelbcpadb', [
            'page' => 'personelbcpadb',
            'members' => $this->members(Member::GROUP_POOLS),
        ]);
    }

    /**
     * Liste « personnel clé » (expérience professionnelle et diplôme).
     *
     * @return Collection<int, StaffProfile>
     */
    private function profiles(): Collection
    {
        if (! StaffProfile::query()->exists()) {
            return collect(StaffProfile::DEFAULTS)
                ->sortBy('position')
                ->values()
                ->map(static fn (array $attributes): StaffProfile => new StaffProfile($attributes));
        }

        return StaffProfile::query()->ordered()->get();
    }

    /**
     * Membres d'un groupe ; bascule sur la liste historique si la table n'a encore rien pour ce groupe.
     *
     * @return Collection<int, Member>
     */
    private function members(string $group): Collection
    {
        if (! Member::query()->where('group', $group)->exists()) {
            return collect(Member::DEFAULTS)
                ->where('group', $group)
                ->sortBy('position')
                ->values()
                ->map(static fn (array $attributes): Member => new Member([...$attributes, 'is_active' => true]));
        }

        return Member::query()
            ->active()
            ->where('group', $group)
            ->ordered()
            ->get();
    }
}
