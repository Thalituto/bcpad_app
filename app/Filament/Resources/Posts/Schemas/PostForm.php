<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Section::make("Contenu de l'article")
                            ->schema([
                                TextInput::make('title')
                                    ->label('Titre')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                RichEditor::make('content')
                                    ->label('Contenu')
                                    ->required()
                                    ->columnSpanFull()
                                    ->toolbarButtons([
                                        ['bold', 'italic', 'underline', 'strike', 'link'],
                                        ['h2', 'h3'],
                                        ['alignStart', 'alignCenter', 'alignEnd'],
                                        ['blockquote', 'bulletList', 'orderedList'],
                                        ['undo', 'redo'],
                                    ]),
                            ])
                            ->columnSpan(2),
                        Section::make('Publication')
                            ->schema([
                                Toggle::make('published')
                                    ->label('Publié')
                                    ->default(false)
                                    ->helperText('Désactivé, l\'article reste un brouillon.'),
                                DateTimePicker::make('published_at')
                                    ->label('Date de publication')
                                    ->seconds(false)
                                    ->native(false)
                                    ->displayFormat('d/m/Y H:i')
                                    ->default(now())
                                    ->required(fn (Get $get): bool => (bool) $get('published'))
                                    ->helperText('Une date future programme la publication.'),
                                Select::make('user_id')
                                    ->label('Auteur')
                                    ->relationship('writer', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->default(fn (): ?int => Auth::id())
                                    ->helperText('Laisser vide pour afficher « BCPAD ».'),
                                FileUpload::make('image')
                                    ->label('Image de couverture')
                                    ->disk('uploads')
                                    ->directory('img/posts')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120)
                                    ->automaticallyResizeImagesToWidth(1600)
                                    ->required()
                                    ->afterStateHydrated(function (FileUpload $component, ?string $state): void {
                                        if (filled($state) && ! str_contains($state, '/')) {
                                            $component->state('img/posts/'.$state);
                                        }
                                    })
                                    ->dehydrateStateUsing(static fn (?string $state): ?string => filled($state) ? basename($state) : null)
                                    ->helperText('JPG, PNG ou WebP, 5 Mo max. Redimensionnée à 1600 px de large.'),
                            ])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}
