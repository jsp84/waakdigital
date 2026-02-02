<?php

namespace App\Filament\Master\Resources\Creatives\Pages;

use App\Filament\Master\Resources\Creatives\CreativeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCreative extends EditRecord
{
    protected static string $resource = CreativeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
