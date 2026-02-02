<?php

namespace App\Filament\Master\Resources\SyncJobs\Pages;

use App\Filament\Master\Resources\SyncJobs\SyncJobResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSyncJobs extends ListRecords
{
    protected static string $resource = SyncJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
