<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Models\Member;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Membre du personnel')
                    ->schema([
                        FileUpload::make('photo')
                            ->label('Photo')
                            ->disk('uploads')
                            ->directory('assets/img/team')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->automaticallyResizeImagesToWidth(800)
                            ->required()
                            ->helperText('JPG, PNG ou WebP, 5 Mo max. Redimensionnée à 800 px de large.'),
                        TextInput::make('name')
                            ->label('Nom')
                            ->maxLength(255)
                            ->helperText('Laisser vide si le nom n’est pas publié.'),
                        TextInput::make('role')
                            ->label('Fonction')
                            ->required()
                            ->maxLength(255),
                        Select::make('group')
                            ->label('Section')
                            ->options([
                                Member::GROUP_KEY => 'Personnel clé',
                                Member::GROUP_POOLS => 'Pools et services',
                            ])
                            ->required()
                            ->default(Member::GROUP_KEY),
                        TextInput::make('position')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Les membres sont affichés par ordre croissant.'),
                        Toggle::make('is_active')
                            ->label('Affiché sur le site')
                            ->default(true),
                    ]),
            ]);
    }
}
