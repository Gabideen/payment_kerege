<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Filament\Resources\PaymentResource\RelationManagers\PaymentRequestsRelationManager;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $recordTitleAttribute = 'invoice_no';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Customer Information')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')->required(),
                        Forms\Components\TextInput::make('last_name')->required(),
                        Forms\Components\TextInput::make('email')->email()->required(),
                        Forms\Components\TextInput::make('phone')->required(),
                        Forms\Components\TextInput::make('company_name'),
                    ])->columns(2),
                Forms\Components\Section::make('Billing Address')
                    ->schema([
                        Forms\Components\Select::make('country_id')
                            ->relationship('country', 'name')
                            ->required(),
                        Forms\Components\TextInput::make('street_address')->required(),
                        Forms\Components\TextInput::make('town_city')->required(),
                        Forms\Components\TextInput::make('state'),
                        Forms\Components\TextInput::make('zipcode')->required(),
                    ])->columns(2),
                Forms\Components\Section::make('Payment Details')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->relationship('product', 'title')
                            ->required(),
                        Forms\Components\TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->prefix('USD'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'PENDING' => 'Pending',
                                'PAID' => 'Paid',
                                'FAILED' => 'Failed',
                                'CANCELLED' => 'Cancelled',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('invoice_no'),
                        Forms\Components\Textarea::make('order_note'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_no')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('first_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('last_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('product.title'),
                Tables\Columns\TextColumn::make('amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'PENDING',
                        'success' => 'PAID',
                        'danger' => ['FAILED', 'CANCELLED'],
                    ]),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'PENDING' => 'Pending',
                        'PAID' => 'Paid',
                        'FAILED' => 'Failed',
                        'CANCELLED' => 'Cancelled',
                    ]),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Customer Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('first_name'),
                        Infolists\Components\TextEntry::make('last_name'),
                        Infolists\Components\TextEntry::make('email'),
                        Infolists\Components\TextEntry::make('phone'),
                        Infolists\Components\TextEntry::make('company_name'),
                    ])->columns(2),
                Infolists\Components\Section::make('Billing Address')
                    ->schema([
                        Infolists\Components\TextEntry::make('country.name'),
                        Infolists\Components\TextEntry::make('street_address'),
                        Infolists\Components\TextEntry::make('town_city'),
                        Infolists\Components\TextEntry::make('state'),
                        Infolists\Components\TextEntry::make('zipcode'),
                    ])->columns(2),
                Infolists\Components\Section::make('Payment Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('product.title'),
                        Infolists\Components\TextEntry::make('amount')->money('USD'),
                        Infolists\Components\TextEntry::make('status')->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'PAID' => 'success',
                                'PENDING' => 'warning',
                                'FAILED' => 'danger',
                                'CANCELLED' => 'danger',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('invoice_no'),
                        Infolists\Components\TextEntry::make('order_note'),
                    ])->columns(2),
                Infolists\Components\Section::make('Payment Requests')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('paymentRequests')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Date')
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('request_body')
                                    ->label('Request')
                                    ->formatStateUsing(fn ($state) => is_string($state)
                                        ? json_encode(json_decode($state), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                        : json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
                                    ->html()
                                    ->extraAttributes([
                                        'class' => 'font-mono text-xs bg-gray-900 text-green-400 p-3 rounded-lg overflow-x-auto whitespace-pre',
                                    ]),
                                Infolists\Components\TextEntry::make('response_body')
                                    ->label('Response')
                                    ->formatStateUsing(fn ($state) => is_string($state)
                                        ? json_encode(json_decode($state), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                        : json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
                                    ->html()
                                    ->extraAttributes([
                                        'class' => 'font-mono text-xs bg-gray-900 text-green-400 p-3 rounded-lg overflow-x-auto whitespace-pre',
                                    ]),
                            ])
                            ->columns(1),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            PaymentRequestsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
            'view' => Pages\ViewPayment::route('/{record}'),
        ];
    }
}