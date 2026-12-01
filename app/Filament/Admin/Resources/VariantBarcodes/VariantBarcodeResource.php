<?php

namespace App\Filament\Admin\Resources\VariantBarcodes;

use App\Filament\Admin\Resources\VariantBarcodes\Pages\CreateVariantBarcode;
use App\Filament\Admin\Resources\VariantBarcodes\Pages\EditVariantBarcode;
use App\Filament\Admin\Resources\VariantBarcodes\Pages\ListVariantBarcodes;
use App\Filament\Admin\Resources\VariantBarcodes\Schemas\VariantBarcodeForm;
use App\Filament\Admin\Resources\VariantBarcodes\Tables\VariantBarcodesTable;
use App\Models\VariantBarcode;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VariantBarcodeResource extends Resource
{
    protected static ?string $model = VariantBarcode::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'barcode';

    public static function form(Schema $schema): Schema
    {
        return VariantBarcodeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VariantBarcodesTable::configure($table);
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
            'index' => ListVariantBarcodes::route('/'),
            'create' => CreateVariantBarcode::route('/create'),
            'edit' => EditVariantBarcode::route('/{record}/edit'),
        ];
    }
}
