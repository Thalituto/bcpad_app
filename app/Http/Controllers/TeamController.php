<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TeamController extends Controller
{
    private const PER_PAGE = 12;

    /**
     * Personnel du BCPAD (/personnel) : trombinoscope paginé (12 membres par page, 3 lignes de 4).
     */
    public function index(Request $request): View
    {
        $all = $this->members();
        $currentPage = max(1, (int) $request->query('page', 1));

        $members = new LengthAwarePaginator(
            $all->forPage($currentPage, self::PER_PAGE)->values(),
            $all->count(),
            self::PER_PAGE,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );

        return view('pages.personelbcpad', [
            'page' => 'personelbcpad',
            'members' => $members,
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
}
