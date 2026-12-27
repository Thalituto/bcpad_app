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
use Filament\Tables\Filters\SelectFilter;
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
                TextColumn::make('group')
                    ->label('Section')
                    ->badge()
                    ->formatStateUsing(static fn (string $state): string => $state === Member::GROUP_POOLS ? 'Pools et services' : 'Personnel clé')
                    ->color(static fn (string $state): string => $state === Member::GROUP_KEY ? 'primary' : 'gray'),
                IconColumn::make('is_active')
                    ->label('Affiché')
                    ->boolean(),
                TextColumn::make('position')
                    ->label('Ordre')
                    ->sortable(),
            ])
            ->defaultSort('group')
            ->filters([
                SelectFilter::make('group')
                    ->label('Section')
                    ->options([
                        Member::GROUP_KEY => 'Personnel clé',
                        Member::GROUP_POOLS => 'Pools et services',
                    ]),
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
