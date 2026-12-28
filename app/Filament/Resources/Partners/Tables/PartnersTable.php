<?php

namespace App\Filament\Resources\Partners\Tables;

use App\Models\Partner;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PartnersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('uploads')
                    ->getStateUsing(static fn (Partner $record): string => $record->logo)
                    ->imageHeight(48)
                    ->imageWidth(84)
                    ->extraImgAttributes(['style' => 'object-fit: contain; border-radius: 4px; background: #ffffff;']),
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('url')
                    ->label('Site web')
                    ->limit(40)
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(static fn (Partner $record): ?string => $record->url, shouldOpenInNewTab: true)
                    ->placeholder('—'),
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
