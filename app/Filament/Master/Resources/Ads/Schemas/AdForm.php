<?php

namespace App\Filament\Master\Resources\Ads\Schemas;

use App\Models\AdSet;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Ad')
                ->columns(2)
                ->schema([
                    Select::make('ad_set_id')
                        ->label('Ad set')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->options(function () {
                            return AdSet::query()
                                ->with(['campaign.adAccount.hotel'])
                                ->orderByDesc('id')
                                ->get()
                                ->mapWithKeys(fn ($s) => [
                                    $s->id => sprintf(
                                        '%s — %s — %s — %s',
                                        $s->campaign?->adAccount?->hotel?->name ?? 'Hotel?',
                                        $s->campaign?->adAccount?->platform ?? 'platform?',
                                        $s->campaign?->name ?? 'Campaign?',
                                        $s->name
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
                            'rejected' => 'Rejected',
                        ])
                        ->default('draft'),

                    Select::make('type')
                        ->label('Type')
                        ->nullable()
                        ->options([
                            'image' => 'Image',
                            'video' => 'Video',
                            'carousel' => 'Carousel',
                            'responsive' => 'Responsive',
                            'text_only' => 'Text only',
                        ])
                        ->searchable(),
                ]),

            Section::make('Advanced')
                ->collapsed()
                ->schema([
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
