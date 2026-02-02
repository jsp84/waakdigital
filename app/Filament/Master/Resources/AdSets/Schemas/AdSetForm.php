<?php

namespace App\Filament\Master\Resources\AdSets\Schemas;

use App\Models\AdCampaign;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdSetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Ad set')
                ->columns(2)
                ->schema([
                    Select::make('ad_campaign_id')
                        ->label('Campaign')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->options(function () {
                            return AdCampaign::query()
                                ->with(['adAccount.hotel'])
                                ->orderByDesc('id')
                                ->get()
                                ->mapWithKeys(fn ($c) => [
                                    $c->id => sprintf(
                                        '%s — %s — %s',
                                        $c->adAccount?->hotel?->name ?? 'Hotel?',
                                        $c->adAccount?->platform ?? 'platform?',
                                        $c->name
                                    ),
                                ])
                                ->toArray();
                        }),

                    TextInput::make('name')
                        ->label('Name')
                        ->required()
                        ->maxLength(255),

                    Select::make('status')
                        ->label('Status')
                        ->required()
                        ->options([
                            'draft' => 'Draft',
                            'active' => 'Active',
                            'paused' => 'Paused',
                            'archived' => 'Archived',
                        ])
                        ->default('draft'),

                    DatePicker::make('start_date')
                        ->label('Start date')
                        ->nullable(),

                    DatePicker::make('end_date')
                        ->label('End date')
                        ->nullable(),

                    TextInput::make('daily_budget_micros')
                        ->label('Daily budget (micros)')
                        ->numeric()
                        ->nullable(),

                    TextInput::make('bid_micros')
                        ->label('Bid (micros)')
                        ->numeric()
                        ->nullable(),
                ]),

            Section::make('Advanced')
                ->collapsed()
                ->schema([
                    Textarea::make('placements')
                        ->label('Placements (JSON)')
                        ->rows(8)
                        ->nullable()
                        ->dehydrateStateUsing(fn ($state) => $state ? json_decode($state, true) : null)
                        ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null),

                    Textarea::make('targeting')
                        ->label('Targeting (JSON)')
                        ->rows(10)
                        ->nullable()
                        ->dehydrateStateUsing(fn ($state) => $state ? json_decode($state, true) : null)
                        ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null),

                    Textarea::make('meta')
                        ->label('Meta (JSON)')
                        ->rows(10)
                        ->nullable()
                        ->dehydrateStateUsing(fn ($state) => $state ? json_decode($state, true) : null)
                        ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null),

                    Textarea::make('external')
                        ->label('External (JSON)')
                        ->rows(10)
                        ->nullable()
                        ->dehydrateStateUsing(fn ($state) => $state ? json_decode($state, true) : null)
                        ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null),
                ]),
        ]);
    }
}
