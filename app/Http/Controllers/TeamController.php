<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\StaffProfile;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Personnel du BCPAD (/personnel) : trombinoscope et tableau « Liste du personnel clé ».
     */
    public function index(): View
    {
        return view('pages.personelbcpad', [
            'page' => 'personelbcpad',
            'members' => $this->members(),
            'profiles' => $this->profiles(),
        ]);
    }

    /**
     * Membres actifs ; bascule sur la liste historique si la table n'a encore rien.
     *
     * @return Collection<int, Member>
     */
    private function members(): Collection
    {
        if (! Member::query()->exists()) {
            return collect(Member::DEFAULTS)
                ->sortBy('position')
                ->values()
                ->map(static fn (array $attributes): Member => new Member([...$attributes, 'is_active' => true]));
        }

        return Member::query()
            ->active()
            ->ordered()
            ->get();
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
}
