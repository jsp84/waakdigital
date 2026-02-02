<?php

namespace App\Filament\Master\Resources\AdSets\Pages;

use App\Filament\Master\Resources\AdSets\AdSetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAdSet extends EditRecord
{
    protected static string $resource = AdSetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
