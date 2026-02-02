<?php

namespace App\Filament\Master\Resources\Hotels\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HotelImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';

    protected static ?string $title = 'Images';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Image')
                ->columns(2)
                ->schema([
                    TextInput::make('url')
                        ->label('URL')
                        ->required()
                        ->url()
                        ->columnSpanFull(),

                    Select::make('tag')
                        ->label('Tag')
                        ->required()
                        ->options([
                            'logo' => 'Logo',
                            'cover' => 'Cover',
                            'room' => 'Room',
                            'exterior' => 'Exterior',
                            'interior' => 'Interior',
                            'lifestyle' => 'Lifestyle',
                            'ad_source' => 'Ad source',
                        ])
                        ->searchable(),

                    TextInput::make('position')
                        ->label('Position')
                        ->numeric()
                        ->default(0)
                        ->required(),

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),

                    // Metadata técnica (opcional, pero útil)
                    TextInput::make('width')
                        ->label('Width')
                        ->numeric()
                        ->nullable(),

                    TextInput::make('height')
                        ->label('Height')
                        ->numeric()
                        ->nullable(),

                    TextInput::make('size_bytes')
                        ->label('Size (bytes)')
                        ->numeric()
                        ->nullable(),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('url')
                    ->label('')
                    ->circular()
                    ->size(40),

                TextColumn::make('tag')
                    ->label('Tag')
                    ->badge()
                    ->sortable(),

                TextColumn::make('position')
                    ->label('Pos')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('url')
                    ->label('URL')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->copyable()
                    ->limit(40),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('Y-m-d H:i')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('New image'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('position', 'asc');
    }
}
