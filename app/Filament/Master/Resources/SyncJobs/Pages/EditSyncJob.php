<?php

namespace App\Filament\Master\Resources\SyncJobs\Pages;

use App\Filament\Master\Resources\SyncJobs\SyncJobResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSyncJob extends EditRecord
{
    protected static string $resource = SyncJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
