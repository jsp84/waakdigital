<?php

namespace App\Filament\Master\Resources\Creatives\Schemas;

use App\Models\Hotel;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CreativeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Creative')
                ->columns(2)
                ->schema([
                    Select::make('hotel_id')
                        ->label('Hotel')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->options(fn () => Hotel::query()->orderBy('name')->pluck('name', 'id')->toArray()),

                    TextInput::make('name')
                        ->label('Name')
                        ->required()
                        ->maxLength(255),

                    Select::make('type')
                        ->label('Type')
                        ->required()
                        ->options([
                            'image' => 'Image',
                            'video' => 'Video',
                            'carousel' => 'Carousel',
                            'responsive' => 'Responsive',
                            'text_only' => 'Text only',
                        ])
                        ->default('image')
                        ->searchable(),

                    Select::make('status')
                        ->label('Status')
                        ->required()
                        ->options([
                            'draft' => 'Draft',
                            'ready' => 'Ready',
                            'archived' => 'Archived',
                        ])
                        ->default('draft'),

                    TextInput::make('headline')
                        ->label('Headline')
                        ->maxLength(255)
                        ->nullable(),

                    TextInput::make('headline_2')
                        ->label('Headline 2')
                        ->maxLength(255)
                        ->nullable(),

                    TextInput::make('headline_3')
                        ->label('Headline 3')
                        ->maxLength(255)
                        ->nullable(),

                    Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull()
                        ->nullable(),

                    Textarea::make('primary_text')
                        ->label('Primary text')
                        ->rows(3)
                        ->columnSpanFull()
                        ->nullable(),

                    TextInput::make('call_to_action')
                        ->label('Call to action')
                        ->maxLength(50)
                        ->nullable(),

                    TextInput::make('landing_url')
                        ->label('Landing URL')
                        ->url()
                        ->columnSpanFull()
                        ->nullable(),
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
                ]),
        ]);
    }
}
