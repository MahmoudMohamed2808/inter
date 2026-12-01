<?php

namespace App\Filament\Admin\Resources\DocumentSequences\Pages;

use App\Filament\Admin\Resources\DocumentSequences\DocumentSequenceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDocumentSequence extends EditRecord
{
    protected static string $resource = DocumentSequenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
