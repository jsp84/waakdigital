<?php

namespace App\Filament\Master\Resources\Ads\RelationManagers;

use App\Models\Creative;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AdCreativesRelationManager extends RelationManager
{
    protected static string $relationship = 'creatives';

    protected static ?string $title = 'Creatives';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Creative')
                ->schema([
                    Select::make('creative_id')
                        ->label('Creative')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->options(function (RelationManager $livewire) {
                            $ad = $livewire->getOwnerRecord();

                            return Creative::query()
                                ->where('hotel_id', $ad->adSet->campaign->adAccount->hotel_id)
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn ($c) => [
                                    $c->id => "{$c->name} ({$c->type})",
                                ])
                                ->toArray();
                        }),

                    Select::make('is_active')
                        ->label('Active')
                        ->options([
                            true => 'Active',
                            false => 'Paused',
                        ])
                        ->default(true),

                    Textarea::make('meta')
                        ->label('Meta (JSON)')
                        ->rows(6)
                        ->nullable()
                        ->dehydrateStateUsing(fn ($state) => $state ? json_decode($state, true) : null)
                        ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Creative')
                    ->wrap(),

                TextColumn::make('type')
                    ->badge(),

                TextColumn::make('pivot.is_active')
                    ->label('Active')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Yes' : 'No'),

                TextColumn::make('status')
                    ->badge(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Attach creative'),
            ])
            ->actions([
                DetachAction::make(),
                EditAction::make(),
            ]);
    }
}
