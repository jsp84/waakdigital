<?php

namespace App\Filament\Master\Resources\AdConnections\Pages;

use App\Filament\Master\Resources\AdConnections\AdConnectionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAdConnection extends EditRecord
{
    protected static string $resource = AdConnectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
