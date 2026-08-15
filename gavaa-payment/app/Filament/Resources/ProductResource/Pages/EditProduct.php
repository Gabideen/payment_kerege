<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('copy_payment_link')
                ->label('Copy payment link')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('gray')
                ->action(function ($livewire) {
                    $url = url('/' . $this->record->getKey());

                    $livewire->js("
                        navigator.clipboard.writeText('{$url}').catch(function() {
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
            Action::make('open_payment_link')
                ->label('Open payment page')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => url('/' . $this->record->getKey()))
                ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
