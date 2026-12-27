<?php

namespace App\Filament\Resources\StaffProfiles\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StaffProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Personnel clé — expérience et diplôme')
                    ->description('Ligne affichée dans le tableau « Liste du personnel clé » de la page Personnel.')
                    ->schema([
                        TextInput::make('designation')
                            ->label('Désignation (nom)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('experience')
                            ->label('Expérience professionnelle')
                            ->maxLength(255)
                            ->placeholder('ex. 27 ans'),
                        TextInput::make('diploma')
                            ->label('Diplôme')
                            ->maxLength(255),
                        TextInput::make('position')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Les lignes sont affichées par ordre croissant.'),
                    ]),
            ]);
    }
}
