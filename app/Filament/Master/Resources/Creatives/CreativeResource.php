<?php

namespace App\Filament\Master\Resources\Creatives;

use App\Filament\Master\Resources\Creatives\Pages\CreateCreative;
use App\Filament\Master\Resources\Creatives\Pages\EditCreative;
use App\Filament\Master\Resources\Creatives\Pages\ListCreatives;
use App\Filament\Master\Resources\Creatives\RelationManagers\CreativeAssetsRelationManager;
use App\Filament\Master\Resources\Creatives\Schemas\CreativeForm;
use App\Filament\Master\Resources\Creatives\Tables\CreativesTable;
use App\Models\Creative;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CreativeResource extends Resource
{
    protected static ?string $model = Creative::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    protected static string|\UnitEnum|null $navigationGroup = 'Ads';
    protected static ?int $navigationSort = 40;
    protected static ?string $navigationLabel = 'Creatives';


    public static function form(Schema $schema): Schema
    {
        return CreativeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CreativesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CreativeAssetsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCreatives::route('/'),
            'create' => CreateCreative::route('/create'),
            'edit' => EditCreative::route('/{record}/edit'),
        ];
    }
}
