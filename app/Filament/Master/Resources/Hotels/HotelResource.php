<?php

namespace App\Filament\Master\Resources\Hotels;

use App\Filament\Master\Resources\Hotels\Pages\CreateHotel;
use App\Filament\Master\Resources\Hotels\Pages\EditHotel;
use App\Filament\Master\Resources\Hotels\Pages\ListHotels;
use App\Filament\Master\Resources\Hotels\RelationManagers\AdAccountsRelationManager;
use App\Filament\Master\Resources\Hotels\Schemas\HotelForm;
use App\Filament\Master\Resources\Hotels\Tables\HotelsTable;
use App\Models\Hotel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HotelResource extends Resource
{
    protected static ?string $model = Hotel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $recordTitleAttribute = 'Hotel';

    protected static ?string $navigationLabel = 'Hotels';
    protected static ?string $pluralModelLabel = 'Hotels';
    protected static ?string $modelLabel = 'Hotel';
    protected static string|null|\UnitEnum $navigationGroup = 'Core';

    // Si quieres ordenar el menú
    protected static ?int $navigationSort = 10;




    public static function form(Schema $schema): Schema
    {
        return HotelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HotelsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            AdAccountsRelationManager::class,
            RelationManagers\HotelImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHotels::route('/'),
            'create' => CreateHotel::route('/create'),
            'edit' => EditHotel::route('/{record}/edit'),
        ];
    }
}
