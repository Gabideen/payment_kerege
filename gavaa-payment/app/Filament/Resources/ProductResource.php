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
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('USD'),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('products'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->money('USD')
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
