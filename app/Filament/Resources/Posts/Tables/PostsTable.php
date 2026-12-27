<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Post;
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

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('uploads')
                    ->getStateUsing(static fn (Post $record): string => 'img/posts/'.$record->image)
                    ->imageHeight(56)
                    ->imageWidth(80)
                    ->extraImgAttributes(['style' => 'object-fit: cover; border-radius: 6px;']),
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(60)
                    ->wrap(),
                TextColumn::make('writer.name')
                    ->label('Auteur')
                    ->placeholder('BCPAD')
                    ->sortable(),
                IconColumn::make('published')
                    ->label('Publié')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Date de publication')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                TernaryFilter::make('published')
                    ->label('Statut')
                    ->placeholder('Tous')
                    ->trueLabel('Publiés')
                    ->falseLabel('Brouillons'),
                SelectFilter::make('user_id')
                    ->label('Auteur')
                    ->relationship('writer', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->visible(static fn (): bool => auth()->user()?->isAdmin() ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(static fn (): bool => auth()->user()?->isAdmin() ?? false),
                ]),
            ]);
    }
}
