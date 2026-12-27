<?php

namespace App\Filament\Resources\Slides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Slide de la page d\'accueil')
                    ->schema([
                        TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('subtitle')
                            ->label('Sous-titre')
                            ->maxLength(255)
                            ->helperText('Phrase affichée sous le titre (facultatif).'),
                        FileUpload::make('image')
                            ->label('Image')
                            ->disk('uploads')
                            ->directory('assets/img/slide')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(6144)
                            ->automaticallyResizeImagesToWidth(1920)
                            ->required()
                            ->helperText('JPG, PNG ou WebP, 6 Mo max. Redimensionnée à 1920 px de large.'),
                        TextInput::make('position')
                            ->label('Ordre d\'affichage')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Les slides sont affichés par ordre croissant.'),
                        Toggle::make('is_active')
                            ->label('Affiché sur le site')
                            ->default(true),
                    ]),
            ]);
    }
}
