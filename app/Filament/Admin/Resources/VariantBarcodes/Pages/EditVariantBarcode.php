<?php

namespace App\Filament\Admin\Resources\VariantBarcodes\Pages;

use App\Filament\Admin\Resources\VariantBarcodes\VariantBarcodeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVariantBarcode extends EditRecord
{
    protected static string $resource = VariantBarcodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
