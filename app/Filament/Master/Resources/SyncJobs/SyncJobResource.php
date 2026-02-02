<?php

namespace App\Filament\Master\Resources\SyncJobs;

use App\Filament\Master\Resources\SyncJobs\Pages\CreateSyncJob;
use App\Filament\Master\Resources\SyncJobs\Pages\EditSyncJob;
use App\Filament\Master\Resources\SyncJobs\Pages\ListSyncJobs;
use App\Filament\Master\Resources\SyncJobs\RelationManagers\SyncLogsRelationManager;
use App\Filament\Master\Resources\SyncJobs\Schemas\SyncJobForm;
use App\Filament\Master\Resources\SyncJobs\Tables\SyncJobsTable;
use App\Models\SyncJob;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SyncJobResource extends Resource
{
    protected static ?string $model = SyncJob::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'job_type';

    protected static string|\UnitEnum|null $navigationGroup = 'Operations';
    protected static ?int $navigationSort = 10;
    protected static ?string $navigationLabel = 'Sync Jobs';



    public static function form(Schema $schema): Schema
    {
        return SyncJobForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SyncJobsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            SyncLogsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSyncJobs::route('/'),
            'create' => CreateSyncJob::route('/create'),
            'edit' => EditSyncJob::route('/{record}/edit'),
        ];
    }
}
