<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Messages\MessageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Slides\SlideResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Resources\Videos\VideoResource;
use App\Models\Activity;
use App\Models\Message;
use App\Models\Post;
use App\Models\User;
use App\Models\Video;
use App\Services\VisitCounter;
use Filament\Auth\Pages\EditProfile;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Str;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    protected static ?string $title = 'Tableau de bord';

    protected static ?string $navigationLabel = 'Tableau de bord';

    protected static ?int $navigationSort = -2;

    /**
     * Le tableau de bord personnalisé affiche son propre bandeau d'accueil.
     */
    public function getHeading(): string|Htmlable|null
    {
        return null;
    }

    /**
     * Données affichées sur le tableau de bord.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $user = auth()->user();
        $isAdmin = $user?->isAdmin() ?? false;

        $published = Post::query()->published()->count();
        $drafts = Post::query()->where('published', false)->count();
        $unread = Message::query()->unread()->count();

        $stats = [
            [
                'label' => 'Articles publiés',
                'value' => $published,
                'sub' => $drafts.' brouillon'.($drafts > 1 ? 's' : ''),
                'icon' => Heroicon::OutlinedNewspaper,
                'tone' => 'orange',
                'url' => PostResource::getUrl('index'),
            ],
            [
                'label' => 'Messages non lus',
                'value' => $unread,
                'sub' => $unread > 0 ? 'À consulter' : 'Tout est à jour',
                'icon' => Heroicon::OutlinedEnvelope,
                'tone' => $unread > 0 ? 'red' : 'green',
                'url' => MessageResource::getUrl('index'),
            ],
        ];

        if ($isAdmin) {
            $users = User::query()->count();
            $admins = User::query()->where('role', User::ROLE_ADMIN)->count();
            $moderators = User::query()->where('role', User::ROLE_MODO)->count();
            $visits = app(VisitCounter::class);

            $stats[] = [
                'label' => 'Utilisateurs',
                'value' => $users,
                'sub' => $admins.' admin · '.$moderators.' modérateur'.($moderators > 1 ? 's' : ''),
                'icon' => Heroicon::OutlinedUsers,
                'tone' => 'blue',
                'url' => UserResource::getUrl('index'),
            ];

            $stats[] = [
                'label' => 'Visites',
                'value' => $visits->current(),
                'sub' => $visits->today().' aujourd’hui',
                'icon' => Heroicon::OutlinedEye,
                'tone' => 'navy',
                'url' => '#bcp-visites',
            ];
        } else {
            $stats[] = [
                'label' => 'Brouillons',
                'value' => $drafts,
                'sub' => 'À finaliser',
                'icon' => Heroicon::OutlinedPencilSquare,
                'tone' => 'blue',
                'url' => PostResource::getUrl('index'),
            ];

            $stats[] = [
                'label' => 'Vidéos',
                'value' => Video::query()->count(),
                'sub' => 'En ligne sur le site',
                'icon' => Heroicon::OutlinedVideoCamera,
                'tone' => 'navy',
                'url' => route('pages.videos'),
            ];
        }

        $recentPosts = Post::query()
            ->with('writer')
            ->latest('published_at')
            ->latest('id')
            ->limit(5)
            ->get();

        $recentMessages = Message::query()
            ->latest()
            ->limit(4)
            ->get();

        $recentActivities = $isAdmin
            ? Activity::query()->with('user')->latest()->limit(5)->get()
            : collect();

        $visitsData = null;

        if ($isAdmin) {
            $lastDays = $visits->lastDays(7);
            $max = max(1, max(array_column($lastDays, 'count') ?: [1]));

            $visitsData = [
                'total' => $visits->current(),
                'baseline' => $visits->baseline(),
                'tracked' => $visits->tracked(),
                'today' => $visits->today(),
                'week' => array_sum(array_column($lastDays, 'count')),
                'days' => $lastDays,
                'max' => $max,
            ];
        }

        return [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'showTwoFactorSuggestion' => $user !== null && blank($user->getAppAuthenticationSecret()),
            'profileUrl' => EditProfile::getUrl(),
            'todayLabel' => Str::ucfirst(now()->locale('fr')->isoFormat('dddd D MMMM Y')),
            'stats' => $stats,
            'unread' => $unread,
            'quickActions' => $this->quickActions($isAdmin, $unread),
            'recentPosts' => $recentPosts,
            'recentMessages' => $recentMessages,
            'recentActivities' => $recentActivities,
            'visits' => $visitsData,
        ];
    }

    /**
     * Raccourcis affichés sous le bandeau d'accueil.
     *
     * @return array<int, array{label: string, url: string, icon: mixed, style: string, external: bool}>
     */
    private function quickActions(bool $isAdmin, int $unread): array
    {
        $actions = [
            [
                'label' => 'Nouvel article',
                'url' => PostResource::getUrl('create'),
                'icon' => Heroicon::OutlinedPlus,
                'style' => 'primary',
                'external' => false,
            ],
            [
                'label' => $unread > 0 ? "Messages ({$unread})" : 'Messages',
                'url' => MessageResource::getUrl('index'),
                'icon' => Heroicon::OutlinedEnvelope,
                'style' => 'ghost',
                'external' => false,
            ],
        ];

        if ($isAdmin) {
            $actions[] = [
                'label' => 'Utilisateurs',
                'url' => UserResource::getUrl('index'),
                'icon' => Heroicon::OutlinedUsers,
                'style' => 'ghost',
                'external' => false,
            ];
            $actions[] = [
                'label' => 'Réglages',
                'url' => ManageSettings::getUrl(),
                'icon' => Heroicon::OutlinedCog6Tooth,
                'style' => 'ghost',
                'external' => false,
            ];
        } else {
            $actions[] = [
                'label' => 'Slides d’accueil',
                'url' => SlideResource::getUrl('index'),
                'icon' => Heroicon::OutlinedPhoto,
                'style' => 'ghost',
                'external' => false,
            ];
            $actions[] = [
                'label' => 'Vidéos',
                'url' => VideoResource::getUrl('index'),
                'icon' => Heroicon::OutlinedVideoCamera,
                'style' => 'ghost',
                'external' => false,
            ];
        }

        $actions[] = [
            'label' => 'Voir le site',
            'url' => route('home'),
            'icon' => Heroicon::OutlinedArrowTopRightOnSquare,
            'style' => 'navy',
            'external' => true,
        ];

        return $actions;
    }
}
