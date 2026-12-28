<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return 'Utilisateurs';
    }

    public static function getModelLabel(): string
    {
        return 'utilisateur';
    }

    public static function getPluralModelLabel(): string
    {
        return 'utilisateurs';
    }

    public static function getRecordTitleAttribute(): ?string
    {
        return 'name';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function canCreate(): bool
    {
        return static::canAccess();
    }

    public static function canEdit(Model $record): bool
    {
        $actor = auth()->user();

        if (! $actor instanceof User) {
            return false;
        }

        if ($actor->isSuperAdmin()) {
            return true;
        }

        // Un administrateur ne peut gérer que les modérateurs (jamais le super admin ni un admin).
        return $actor->isAdmin() && $record->role === User::ROLE_MODO;
    }

    public static function canDelete(Model $record): bool
    {
        $actor = auth()->user();

        if (! $actor instanceof User) {
            return false;
        }

        // Le super administrateur est unique et ne peut jamais être supprimé.
        if ($record->isSuperAdmin() || $record->getKey() === $actor->getKey()) {
            return false;
        }

        if ($actor->isSuperAdmin()) {
            return true;
        }

        // Un administrateur ne peut supprimer que les modérateurs.
        return $actor->isAdmin() && $record->role === User::ROLE_MODO;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    /**
     * Un administrateur ne voit jamais le compte super administrateur.
     *
     * @return Builder<User>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (! (auth()->user()?->isSuperAdmin() ?? false)) {
            $query->where('role', '!=', User::ROLE_SUPERADMIN);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
