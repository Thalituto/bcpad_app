<?php

namespace App\Filament\Resources\Messages\Tables;

use App\Models\Message;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Expéditeur')
                    ->description(static fn (Message $record): string => $record->email)
                    ->searchable(['name', 'email'])
                    ->sortable(),
                TextColumn::make('subject')
                    ->label('Objet')
                    ->limit(60)
                    ->searchable()
                    ->wrap(),
                TextColumn::make('read_at')
                    ->label('Statut')
                    ->badge()
                    ->getStateUsing(static fn (Message $record): string => $record->isUnread() ? 'Nouveau' : 'Lu')
                    ->color(static fn (string $state): string => $state === 'Nouveau' ? 'danger' : 'gray'),
                TextColumn::make('created_at')
                    ->label('Reçu le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('unread')
                    ->label('Non lus uniquement')
                    ->query(static fn (Builder $query): Builder => $query->unread())
                    ->toggle(),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make()
                    ->visible(static fn (): bool => auth()->user()?->isAdmin() ?? false),
            ]);
    }
}
