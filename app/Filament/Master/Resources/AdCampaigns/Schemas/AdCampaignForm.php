<?php

namespace App\Filament\Master\Resources\AdCampaigns\Schemas;

use App\Models\AdAccount;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdCampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Campaign')
                ->columns(2)
                ->schema([
                    Select::make('ad_account_id')
                        ->label('Ad account')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->options(function () {
                            // Label "Hotel — Platform — AccountID"
                            return AdAccount::query()
                                ->with('hotel')
                                ->orderByDesc('id')
                                ->get()
                                ->mapWithKeys(fn ($acc) => [
                                    $acc->id => sprintf(
                                        '%s — %s — %s',
                                        $acc->hotel?->name ?? 'Hotel?',
                                        $acc->platform,
                                        $acc->account_id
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

                    TextInput::make('objective')
                        ->label('Objective')
                        ->maxLength(255)
                        ->nullable()
                        ->helperText('Ej: bookings, leads, traffic...'),

                    DatePicker::make('start_date')
                        ->label('Start date')
                        ->nullable(),

                    DatePicker::make('end_date')
                        ->label('End date')
                        ->nullable(),

                    TextInput::make('daily_budget_micros')
                        ->label('Daily budget (micros)')
                        ->numeric()
                        ->nullable()
                        ->helperText('Ej: 10€ = 10000000 micros'),

                    TextInput::make('total_budget_micros')
                        ->label('Total budget (micros)')
                        ->numeric()
                        ->nullable(),

                    TextInput::make('bid_strategy')
                        ->label('Bid strategy')
                        ->maxLength(255)
                        ->nullable(),
                ]),

            Section::make('Advanced')
                ->collapsed()
                ->schema([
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
