<?php

namespace App\Filament\Resources\Messages\Schemas;

use App\Models\Message;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Expéditeur')
                    ->schema([
                        TextEntry::make('name')->label('Nom'),
                        TextEntry::make('email')->label('Adresse e-mail')->copyable(),
                        TextEntry::make('created_at')->label('Reçu le')->dateTime('d/m/Y à H:i'),
                        TextEntry::make('read_at')
                            ->label('Statut')
                            ->badge()
                            ->getStateUsing(static fn (Message $record): string => $record->isUnread() ? 'Nouveau' : 'Lu')
                            ->color(static fn (string $state): string => $state === 'Nouveau' ? 'danger' : 'gray'),
                    ])
                    ->columns(2),
                Section::make('Message')
                    ->schema([
                        TextEntry::make('subject')->label('Objet')->columnSpanFull(),
                        TextEntry::make('body')
                            ->label('Contenu')
                            ->columnSpanFull()
                            ->extraAttributes(['style' => 'white-space: pre-line;']),
                    ]),
            ]);
    }
}
