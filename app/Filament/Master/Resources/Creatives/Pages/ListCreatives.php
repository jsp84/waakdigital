<?php

namespace App\Filament\Master\Resources\Creatives\Pages;

use App\Filament\Master\Resources\Creatives\CreativeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCreatives extends ListRecords
{
    protected static string $resource = CreativeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
