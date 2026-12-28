<?php

namespace App\Filament\Resources\Activities;

use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Models\Activity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return "Journal d'activité";
    }

    public static function getModelLabel(): string
    {
        return 'activité';
    }

    public static function getPluralModelLabel(): string
    {
        return 'journal d\'activité';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Utilisateur')
                    ->placeholder('Système'),
                TextColumn::make('action')
                    ->label('Action')
                    ->badge()
                    ->formatStateUsing(static fn (string $state): string => self::actionLabels()[$state] ?? $state)
                    ->color(static fn (string $state): string => self::actionColor($state)),
                TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->wrap(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }

    /**
     * @return array<string, string>
     */
    private static function actionLabels(): array
    {
        return [
            'post.created' => 'Article créé',
            'post.updated' => 'Article modifié',
            'post.deleted' => 'Article supprimé',
            'user.created' => 'Utilisateur créé',
            'user.updated' => 'Utilisateur modifié',
            'user.deleted' => 'Utilisateur supprimé',
            'video.created' => 'Vidéo ajoutée',
            'video.updated' => 'Vidéo modifiée',
            'video.deleted' => 'Vidéo supprimée',
            'message.received' => 'Message reçu',
            'message.read' => 'Message lu',
            'message.unread' => 'Message non lu',
            'message.deleted' => 'Message supprimé',
            'member.created' => 'Membre ajouté',
            'member.updated' => 'Membre modifié',
            'member.deleted' => 'Membre supprimé',
            'partner.created' => 'Partenaire ajouté',
            'partner.updated' => 'Partenaire modifié',
            'partner.deleted' => 'Partenaire supprimé',
            'gallery.created' => 'Photo de galerie ajoutée',
            'gallery.updated' => 'Photo de galerie modifiée',
            'gallery.deleted' => 'Photo de galerie supprimée',
        ];
    }

    private static function actionColor(string $action): string
    {
        return match (true) {
            str_ends_with($action, '.deleted') => 'danger',
            str_ends_with($action, '.created'), $action === 'message.received' => 'success',
            default => 'info',
        };
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivities::route('/'),
        ];
    }
}
