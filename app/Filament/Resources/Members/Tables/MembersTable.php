<?php

namespace App\Filament\Resources\Members\Tables;

use App\Models\Member;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('Photo')
                    ->disk('uploads')
                    ->getStateUsing(static fn (Member $record): string => $record->photo)
                    ->imageHeight(56)
                    ->imageWidth(46)
                    ->extraImgAttributes(['style' => 'object-fit: cover; border-radius: 6px;']),
                TextColumn::make('name')
                    ->label('Nom')
                    ->placeholder('—')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('role')
                    ->label('Fonction')
                    ->searchable()
                    ->wrap(),
                IconColumn::make('is_active')
                    ->label('Affiché')
                    ->boolean(),
                TextColumn::make('position')
                    ->label('Ordre')
                    ->sortable(),
            ])
            ->defaultSort('position')
            ->reorderable('position')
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
