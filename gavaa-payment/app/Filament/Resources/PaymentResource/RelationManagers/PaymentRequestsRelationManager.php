<?php

namespace App\Filament\Resources\PaymentResource\RelationManagers;

use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentRequestsRelationManager extends RelationManager
{
    protected static string $relationship = 'paymentRequests';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->infolist(fn (Infolist $infolist) => $this->requestInfolist($infolist)),
            ]);
    }

    public function requestInfolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Request Body')
                    ->schema([
                        Infolists\Components\TextEntry::make('request_body')
                            ->label('')
                            ->formatStateUsing(fn ($state) => is_string($state)
                                ? json_encode(json_decode($state), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                : json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
                            ->html()
                            ->extraAttributes([
                                'class' => 'font-mono text-sm bg-gray-900 text-green-400 p-4 rounded-lg overflow-x-auto whitespace-pre',
                            ]),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Response Body')
                    ->schema([
                        Infolists\Components\TextEntry::make('response_body')
                            ->label('')
                            ->formatStateUsing(fn ($state) => is_string($state)
                                ? json_encode(json_decode($state), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                : json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
                            ->html()
                            ->extraAttributes([
                                'class' => 'font-mono text-sm bg-gray-900 text-green-400 p-4 rounded-lg overflow-x-auto whitespace-pre',
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}