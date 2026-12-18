<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Tour Overview')
                    ->schema([
                        Forms\Components\TextInput::make('tour_code')
                            ->label('Tour ID / Code')
                            ->placeholder('e.g. LGK1')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tour_url')
                            ->label('Tour URL (Website)')
                            ->url()
                            ->placeholder('https://travel-to-mongolia.com/tours/orkhon-valley')
                            ->maxLength(500),
                        Forms\Components\TextInput::make('tour_type')
                            ->label('Tour Type')
                            ->placeholder('e.g. Joining Tour, Private Tour')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('duration')
                            ->placeholder('e.g. 8 Days / 7 Nights')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('days')
                            ->numeric()
                            ->minValue(1),
                        Forms\Components\TextInput::make('nights')
                            ->numeric()
                            ->minValue(0),
                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->directory('products')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description')
                            ->label('Overview / Description')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('highlights')
                            ->label('Tour Highlights')
                            ->placeholder('Add highlight and press Enter')
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('route')
                            ->label('Route / Directions')
                            ->placeholder('Add stop (e.g. Ulaanbaatar) and press Enter')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Pricing & Booking')
                    ->schema([
                        Forms\Components\TextInput::make('price_per_person')
                            ->label('Tour Price Per Person (USD)')
                            ->numeric()
                            ->prefix('USD'),
                        Forms\Components\TextInput::make('selected_pax')
                            ->label('Travelers (Pax)')
                            ->numeric()
                            ->default(1),
                        Forms\Components\TextInput::make('total_price')
                            ->label('Total Price (USD)')
                            ->numeric()
                            ->prefix('USD'),
                        Forms\Components\TextInput::make('deposit_amount')
                            ->label('Reserve Deposit (USD)')
                            ->numeric()
                            ->prefix('USD'),
                        Forms\Components\TextInput::make('amount')
                            ->label('Charge Amount (USD)')
                            ->required()
                            ->numeric()
                            ->prefix('USD'),
                        Forms\Components\TextInput::make('price_note')
                            ->placeholder('Prices are per person and may vary by travel date, group size and season.')
                            ->columnSpanFull(),
                        Forms\Components\DatePicker::make('start_date'),
                        Forms\Components\DatePicker::make('end_date'),
                        Forms\Components\Toggle::make('is_active')->default(true),
                    ])->columns(2),

                Forms\Components\Section::make('Customer Contact Information')
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('first_name')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('last_name')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->maxLength(255),
                        Forms\Components\Select::make('country_id')
                            ->label('Country / Nationality')
                            ->relationship('country', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Textarea::make('order_note')
                            ->label('Message / Special Request')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tour_code')
                    ->label('Tour ID')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tour_type')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('deposit_amount')
                    ->label('Deposit')
                    ->money('USD')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_url')
                    ->label('Payment link')
                    ->getStateUsing(fn (Product $record): string => url('/' . $record->getKey()))
                    ->copyable()
                    ->copyMessage('Payment link copied!')
                    ->copyMessageDuration(1500)
                    ->icon('heroicon-m-link')
                    ->color('primary')
                    ->limit(40)
                    ->tooltip(fn (Product $record): string => url('/' . $record->getKey()))
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('copy_payment_link')
                    ->label('Copy link')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('gray')
                    ->action(function (Product $record, $livewire) {
                        $url = url('/' . $record->getKey());

                        $livewire->js("
                            navigator.clipboard.writeText('{$url}').then(function() {
                                window.dispatchEvent(new CustomEvent('filament-notification', {
                                    detail: { status: 'success', message: 'Payment link copied to clipboard' }
                                }));
                            }).catch(function() {
                                var ta = document.createElement('textarea');
                                ta.value = '{$url}';
                                document.body.appendChild(ta);
                                ta.select();
                                document.execCommand('copy');
                                document.body.removeChild(ta);
                            });
                        ");

                        Notification::make()
                            ->title('Payment link copied')
                            ->body($url)
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('open_tour_website')
                    ->label('Website')
                    ->icon('heroicon-o-globe-alt')
                    ->color('gray')
                    ->url(fn (Product $record): ?string => $record->tour_url)
                    ->openUrlInNewTab()
                    ->visible(fn (Product $record): bool => !empty($record->tour_url)),
                Tables\Actions\Action::make('open_payment_link')
                    ->label('Open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Product $record): string => url('/' . $record->getKey()))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
