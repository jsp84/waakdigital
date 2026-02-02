<?php

namespace App\Filament\Master\Resources\AdSets\Pages;

use App\Filament\Master\Resources\AdSets\AdSetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAdSets extends ListRecords
{
    protected static string $resource = AdSetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
