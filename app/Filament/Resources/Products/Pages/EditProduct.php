<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            Action::make('gallery')
            ->label('Manage Gallery')
            ->icon('heroicon-o-photo')
            ->url(fn (): string => ProductResource::getUrl('gallery', ['record' => $this->record])),
        ];
    }
}
