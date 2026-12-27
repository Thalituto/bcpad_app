<?php

namespace App\Filament\Resources\StaffProfiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StaffProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('designation')
                    ->label('Désignation')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('experience')
                    ->label('Expérience professionnelle')
                    ->placeholder('—'),
                TextColumn::make('diploma')
                    ->label('Diplôme')
                    ->searchable()
                    ->wrap(),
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
