<?php

namespace App\Filament\Admin\Resources\VariantBarcodes\Pages;

use App\Filament\Admin\Resources\VariantBarcodes\VariantBarcodeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVariantBarcodes extends ListRecords
{
    protected static string $resource = VariantBarcodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
