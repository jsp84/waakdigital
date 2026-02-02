<?php

namespace App\Filament\Master\Resources\AdSets;

use App\Filament\Master\Resources\AdSets\Pages\CreateAdSet;
use App\Filament\Master\Resources\AdSets\Pages\EditAdSet;
use App\Filament\Master\Resources\AdSets\Pages\ListAdSets;
use App\Filament\Master\Resources\AdSets\Schemas\AdSetForm;
use App\Filament\Master\Resources\AdSets\Tables\AdSetsTable;
use App\Models\AdSet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AdSetResource extends Resource
{
    protected static ?string $model = AdSet::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'AdSet';

    public static function form(Schema $schema): Schema
    {
        return AdSetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdSetsTable::configure($table);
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
            'index' => ListAdSets::route('/'),
            'create' => CreateAdSet::route('/create'),
            'edit' => EditAdSet::route('/{record}/edit'),
        ];
    }
}
