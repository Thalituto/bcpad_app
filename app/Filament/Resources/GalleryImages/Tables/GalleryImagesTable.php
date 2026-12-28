<?php

namespace App\Filament\Resources\GalleryImages\Tables;

use App\Models\GalleryImage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class GalleryImagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo')
                    ->disk('uploads')
                    ->getStateUsing(static fn (GalleryImage $record): string => $record->image)
                    ->imageHeight(56)
                    ->imageWidth(84)
                    ->extraImgAttributes(['style' => 'object-fit: cover; border-radius: 6px;']),
                TextColumn::make('title')
                    ->label('Légende')
                    ->searchable()
                    ->sortable()
                    ->limit(60)
                    ->wrap(),
                TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->formatStateUsing(static fn (string $state): string => GalleryImage::CATEGORIES[$state] ?? $state)
                    ->color('gray'),
                IconColumn::make('is_featured')
                    ->label('Accueil')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Affichée')
                    ->boolean(),
                TextColumn::make('position')
                    ->label('Ordre')
                    ->sortable(),
            ])
            ->defaultSort('position')
            ->reorderable('position')
            ->filters([
                SelectFilter::make('category')
                    ->label('Catégorie')
                    ->options(GalleryImage::CATEGORIES),
                TernaryFilter::make('is_featured')
                    ->label('Mise en avant accueil')
                    ->placeholder('Toutes')
                    ->trueLabel('Mises en avant')
                    ->falseLabel('Non mises en avant'),
                TernaryFilter::make('is_active')
                    ->label('Statut')
                    ->placeholder('Toutes')
                    ->trueLabel('Affichées')
                    ->falseLabel('Masquées'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
