<?php

namespace App\Filament\Resources\ProductVariations;

use App\Filament\Resources\ProductVariations\Pages\CreateProductVariations;
use App\Filament\Resources\ProductVariations\Pages\EditProductVariations;
use App\Filament\Resources\ProductVariations\Pages\ListProductVariations;
use App\Filament\Resources\ProductVariations\Schemas\ProductVariationsForm;
use App\Filament\Resources\ProductVariations\Tables\ProductVariationsTable;
use App\Models\Variation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductVariationsResource extends Resource
{
    protected static ?string $model = Variation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Variable;

    protected static ?string $recordTitleAttribute = 'Variation';

    public static function form(Schema $schema): Schema
    {
        return ProductVariationsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductVariationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductVariations::route('/'),
            'create' => CreateProductVariations::route('/create'),
            'edit' => EditProductVariations::route('/{record}/edit'),
        ];
    }
}
