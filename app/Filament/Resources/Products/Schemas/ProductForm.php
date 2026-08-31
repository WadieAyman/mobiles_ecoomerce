<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),

                TextInput::make('desciption')
                    ->required(),

                FileUpload::make('image')
                    ->image()
                    ->required(),

                Select::make('category_id')
                    ->relationship('category', 'sub_name')
                    ->preload()
                    ->searchable()
                    ->required(),
                Repeater::make('variations')
                    ->relationship('variations') // Links to Product::variants()
                    ->schema([
                        // KeyValue allows dynamic attributes: Key = "Color", Value = "Blue"
                        KeyValue::make('attributes')
                            ->label('Variant Options')
                            ->keyLabel('Attribute (e.g., Color, RAM)')
                            ->valueLabel('Value (e.g., Black, 12GB)')
                            ->reorderable()
                            ->columnSpanFull(),

                        TextInput::make('sku')
                            ->label('SKU')
                            ->required(),

                        TextInput::make('price')
                            ->label('Price')
                            ->numeric()
                            ->prefix('$')
                            ->required(),

                        TextInput::make('stock')
                            ->label('Stock Quantity')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        FileUpload::make('image')
                            ->label('Variant Image')
                            ->image()
                            ->directory('products/variants')
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->defaultItems(1)
                    ->reorderableWithDragAndDrop()
                    ->collapsible()
                    ->itemLabel(
                        fn(array $state): ?string =>
                        !empty($state['attributes'])
                            ? collect($state['attributes'])->map(fn($val, $key) => "$key: $val")->implode(' / ')
                            : 'New Variant'
                    )
                    ->columnSpanFull(),
            ]);
    }
}
