<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Resources\Pages\EditRecord;

class ManageProductImages extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'معرض صور المنتج';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Repeater::make('galleryImages')
                    ->relationship('galleryImages') // اسم العلاقة في موديل Product
                    ->label('صور المعرض')
                    ->schema([
                        FileUpload::make('image')
                            ->label('الصورة')
                            ->image()
                            ->directory('products/gallery')
                            ->required(),
                    ])
                    ->defaultItems(3)
                    ->grid(3) // عرض الصور في 3 أعمدة
                    ->columnSpanFull(),
            ]);
    }
}
