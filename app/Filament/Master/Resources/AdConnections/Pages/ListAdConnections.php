<?php

namespace App\Filament\Master\Resources\AdConnections\Pages;

use App\Filament\Master\Resources\AdConnections\AdConnectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAdConnections extends ListRecords
{
    protected static string $resource = AdConnectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
