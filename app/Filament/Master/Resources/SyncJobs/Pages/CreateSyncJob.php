<?php

namespace App\Filament\Master\Resources\SyncJobs\Pages;

use App\Filament\Master\Resources\SyncJobs\SyncJobResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSyncJob extends CreateRecord
{
    protected static string $resource = SyncJobResource::class;
}
