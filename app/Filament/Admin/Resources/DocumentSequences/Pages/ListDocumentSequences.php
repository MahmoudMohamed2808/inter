<?php

namespace App\Filament\Admin\Resources\DocumentSequences\Pages;

use App\Filament\Admin\Resources\DocumentSequences\DocumentSequenceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDocumentSequences extends ListRecords
{
    protected static string $resource = DocumentSequenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
