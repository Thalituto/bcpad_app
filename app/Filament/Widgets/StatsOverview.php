<?php

namespace App\Filament\Widgets;

use App\Models\Message;
use App\Models\Post;
use App\Models\User;
use App\Services\VisitCounter;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $published = Post::query()->published()->count();
        $drafts = Post::query()->where('published', false)->count();
        $unread = Message::query()->unread()->count();
        $users = User::query()->count();
        $visits = app(VisitCounter::class)->current();

        return [
            Stat::make('Articles publiés', $published)
                ->description($drafts.' brouillon'.($drafts > 1 ? 's' : ''))
                ->descriptionIcon(Heroicon::OutlinedDocumentText)
                ->icon(Heroicon::OutlinedNewspaper)
                ->color('primary'),
            Stat::make('Messages non lus', $unread)
                ->description($unread > 0 ? 'À consulter' : 'Tout est à jour')
                ->descriptionIcon(Heroicon::OutlinedEnvelope)
                ->icon(Heroicon::OutlinedEnvelope)
                ->color($unread > 0 ? 'danger' : 'success'),
            Stat::make('Utilisateurs', $users)
                ->description('Administrateurs et modérateurs')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->icon(Heroicon::OutlinedUsers)
                ->color('info'),
            Stat::make('Visites', number_format($visits, 0, ',', ' '))
                ->description('Depuis la mise en ligne')
                ->descriptionIcon(Heroicon::OutlinedEye)
                ->icon(Heroicon::OutlinedEye)
                ->color('gray'),
        ];
    }
}
