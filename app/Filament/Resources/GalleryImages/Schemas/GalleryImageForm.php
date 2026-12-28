<?php

namespace App\Filament\Resources\GalleryImages\Schemas;

use App\Models\GalleryImage;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Photo de la galerie')
                    ->description('La photo s’affiche dans la galerie publique (/galerie) et, si elle est mise en avant, dans le bloc « Quelques réalisations du BCPAD en images » de l’accueil.')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Image')
                            ->disk('uploads')
                            ->directory('assetsgallery/images/galerie')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(6144)
                            ->automaticallyResizeImagesToWidth(1600)
                            ->required()
                            ->helperText('JPG, PNG ou WebP, 6 Mo max. Redimensionnée à 1600 px de large.'),
                        TextInput::make('title')
                            ->label('Légende / titre')
                            ->required()
                            ->maxLength(255),
                        Select::make('category')
                            ->label('Catégorie')
                            ->options(GalleryImage::CATEGORIES)
                            ->required()
                            ->default('ponts'),
                        Textarea::make('description')
                            ->label('Description (bloc accueil)')
                            ->rows(3)
                            ->maxLength(500)
                            ->helperText('Texte affiché sous le titre lorsque la photo est mise en avant sur la page d’accueil.'),
                        Toggle::make('is_featured')
                            ->label('Mettre en avant sur la page d’accueil')
                            ->helperText('Les photos mises en avant apparaissent dans « Quelques réalisations du BCPAD en images » sur l’accueil.'),
                        TextInput::make('position')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Les photos sont affichées par ordre croissant dans chaque catégorie.'),
                        Toggle::make('is_active')
                            ->label('Affichée sur le site')
                            ->default(true),
                    ]),
            ]);
    }
}
