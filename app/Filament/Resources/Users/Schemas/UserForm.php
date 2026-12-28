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
                            ->options(User::roleOptions())
                            ->required()
                            ->default(User::ROLE_MODO)
                            ->disabled(static fn (?User $record): bool => $record?->getKey() === auth()->id())
                            ->helperText('Super administrateur : tout, y compris les utilisateurs. Administrateur : contenu, réglages et journal d’activité. Modérateur : contenu du site uniquement.'),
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
