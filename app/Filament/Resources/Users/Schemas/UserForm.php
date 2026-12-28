<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Compte')
                    ->description(static fn (string $operation): string => $operation === 'create'
                        ? 'Un mot de passe sécurisé sera généré automatiquement à la création, envoyé par e-mail au nouvel utilisateur et affiché une seule fois dans l’administration.'
                        : '')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom complet')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Adresse e-mail')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('role')
                            ->label('Rôle')
                            ->options(static function (?User $record): array {
                                if ($record?->isSuperAdmin()) {
                                    return [User::ROLE_SUPERADMIN => 'Super administrateur (unique)'];
                                }

                                if (! auth()->user()?->isSuperAdmin()) {
                                    return [User::ROLE_MODO => 'Modérateur'];
                                }

                                return [
                                    User::ROLE_ADMIN => 'Administrateur',
                                    User::ROLE_MODO => 'Modérateur',
                                ];
                            })
                            ->required()
                            ->default(User::ROLE_MODO)
                            ->disabled(static fn (?User $record): bool => $record?->getKey() === auth()->id() || ($record?->isSuperAdmin() ?? false))
                            ->helperText(static fn (?User $record): string => $record?->isSuperAdmin()
                                ? 'Le super administrateur est unique : son rôle ne peut pas être modifié.'
                                : (auth()->user()?->isSuperAdmin()
                                    ? 'Vous pouvez créer des administrateurs et des modérateurs. Il ne peut y avoir qu’un seul super administrateur.'
                                    : 'Vous pouvez créer et gérer uniquement les modérateurs.')),
                        TextInput::make('password')
                            ->label('Nouveau mot de passe')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->maxLength(255)
                            ->visible(static fn (string $operation): bool => $operation === 'edit')
                            ->dehydrated(static fn (?string $state): bool => filled($state))
                            ->helperText('Laisser vide pour conserver le mot de passe actuel.'),
                    ]),
            ]);
    }
}
