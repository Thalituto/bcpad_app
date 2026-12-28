<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Partenaire')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->disk('uploads')
                            ->directory('assets/img/partenaires')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(3072)
                            ->automaticallyResizeImagesToWidth(600)
                            ->helperText('JPG, PNG ou WebP, 3 Mo max. Le logo s’affiche sur la page Partenaires et dans le pied de page.'),
                        TextInput::make('url')
                            ->label('Site web (facultatif)')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://…'),
                        TextInput::make('position')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Les partenaires sont affichés par ordre croissant.'),
                        Toggle::make('is_active')
                            ->label('Affiché sur le site')
                            ->default(true),
                    ]),
            ]);
    }
}
