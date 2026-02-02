<?php

namespace App\Filament\Master\Resources\AdConnections;

use App\Filament\Master\Resources\AdConnections\Pages\CreateAdConnection;
use App\Filament\Master\Resources\AdConnections\Pages\EditAdConnection;
use App\Filament\Master\Resources\AdConnections\Pages\ListAdConnections;
use App\Filament\Master\Resources\AdConnections\Schemas\AdConnectionForm;
use App\Filament\Master\Resources\AdConnections\Tables\AdConnectionsTable;
use App\Models\AdConnection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdConnectionResource extends Resource
{
    protected static ?string $model = AdConnection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'label';
    protected static string|null|\UnitEnum $navigationGroup = 'Core';
    protected static ?int $navigationSort = 20;


    public static function form(Schema $schema): Schema
    {
        return AdConnectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdConnectionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdConnections::route('/'),
            'create' => CreateAdConnection::route('/create'),
            'edit' => EditAdConnection::route('/{record}/edit'),
        ];
    }
}
