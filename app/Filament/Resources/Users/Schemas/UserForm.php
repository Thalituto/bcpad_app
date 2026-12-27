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
                            ->options([
                                User::ROLE_ADMIN => 'Administrateur',
                                User::ROLE_MODO => 'Modérateur',
                            ])
                            ->required()
                            ->default(User::ROLE_MODO)
                            ->disabled(static fn (?User $record): bool => $record?->getKey() === auth()->id())
                            ->helperText('Un administrateur gère tout ; un modérateur gère les articles et consulte les messages.'),
                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->maxLength(255)
                            ->required(static fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(static fn (?string $state): bool => filled($state))
                            ->helperText(static fn (string $operation): string => $operation === 'edit'
                                ? 'Laisser vide pour conserver le mot de passe actuel.'
                                : '8 caractères minimum.'),
                    ]),
            ]);
    }
}
