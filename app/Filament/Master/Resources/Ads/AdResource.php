<?php

namespace App\Filament\Master\Resources\Ads;

use App\Filament\Master\Resources\Ads\Pages\CreateAd;
use App\Filament\Master\Resources\Ads\Pages\EditAd;
use App\Filament\Master\Resources\Ads\Pages\ListAds;
use App\Filament\Master\Resources\Ads\RelationManagers\AdCreativesRelationManager;
use App\Filament\Master\Resources\Ads\Schemas\AdForm;
use App\Filament\Master\Resources\Ads\Tables\AdsTable;
use App\Models\Ad;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdResource extends Resource
{
    protected static ?string $model = Ad::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PuzzlePiece;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Ads';
    protected static ?int $navigationSort = 30;

    protected static string|null|\UnitEnum $navigationGroup = 'Ads';


    public static function form(Schema $schema): Schema
    {
        return AdForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            AdCreativesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAds::route('/'),
            'create' => CreateAd::route('/create'),
            'edit' => EditAd::route('/{record}/edit'),
        ];
    }
}
