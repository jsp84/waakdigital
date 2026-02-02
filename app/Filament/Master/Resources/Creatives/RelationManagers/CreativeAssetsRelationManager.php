<?php

namespace App\Filament\Master\Resources\Creatives\RelationManagers;

use App\Models\HotelImage;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CreativeAssetsRelationManager extends RelationManager
{
    protected static string $relationship = 'assets';

    protected static ?string $title = 'Assets';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Asset')
                ->columns(2)
                ->schema([
                    Select::make('asset_type')
                        ->label('Asset type')
                        ->required()
                        ->options([
                            'image' => 'Image',
                            'logo' => 'Logo',
                            'video' => 'Video',
                            'text' => 'Text',
                            'headline' => 'Headline',
                            'description' => 'Description',
                            'primary_text' => 'Primary text',
                        ])
                        ->searchable()
                        ->live(),

                    TextInput::make('position')
                        ->label('Position')
                        ->numeric()
                        ->required()
                        ->default(0),

                    // Selector de imagen del hotel (solo cuando el asset sea visual)
                    Select::make('hotel_image_id')
                        ->label('Hotel image')
                        ->nullable()
                        ->searchable()
                        ->preload()
                        ->options(function (RelationManager $livewire) {
                            $creative = $livewire->getOwnerRecord();

                            return HotelImage::query()
                                ->where('hotel_id', $creative->hotel_id)
                                ->orderBy('tag')
                                ->orderBy('position')
                                ->pluck('url', 'id')
                                ->toArray();
                        })
                        ->helperText('Se filtra por el hotel de esta creative.')
                        ->visible(fn (callable $get) => in_array($get('asset_type'), ['image', 'logo', 'video'], true)),

                    // Texto inline (solo cuando sea asset de copy)
                    Textarea::make('text')
                        ->label('Text')
                        ->rows(4)
                        ->nullable()
                        ->columnSpanFull()
                        ->visible(fn (callable $get) => in_array($get('asset_type'), ['text', 'headline', 'description', 'primary_text'], true)),

                    Textarea::make('meta')
                        ->label('Meta (JSON)')
                        ->rows(8)
                        ->nullable()
                        ->columnSpanFull()
                        ->dehydrateStateUsing(fn ($state) => $state ? json_decode($state, true) : null)
                        ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('hotelImage.url')
                    ->label('')
                    ->circular()
                    ->size(36)
                    ->toggleable(),

                TextColumn::make('asset_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),

                TextColumn::make('position')
                    ->label('Pos')
                    ->sortable(),

                TextColumn::make('text')
                    ->label('Text')
                    ->limit(40)
                    ->wrap()
                    ->toggleable(),

                TextColumn::make('hotel_image_id')
                    ->label('Image ID')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('New asset'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('position', 'asc');
    }
}
