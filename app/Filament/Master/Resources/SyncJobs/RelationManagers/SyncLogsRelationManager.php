<?php

namespace App\Filament\Master\Resources\SyncJobs\RelationManagers;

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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SyncLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'logs';

    protected static ?string $title = 'Logs';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Log')
                ->columns(2)
                ->schema([
                    Select::make('level')
                        ->label('Level')
                        ->required()
                        ->options([
                            'info' => 'Info',
                            'warning' => 'Warning',
                            'error' => 'Error',
                        ])
                        ->default('info'),

                    TextInput::make('entity_type')
                        ->label('Entity type')
                        ->maxLength(50)
                        ->nullable()
                        ->helperText('campaign | ad_set | ad | creative | asset | account | etc.'),

                    TextInput::make('entity_id')
                        ->label('Entity ID')
                        ->numeric()
                        ->nullable(),

                    TextInput::make('external_id')
                        ->label('External ID')
                        ->maxLength(150)
                        ->nullable(),

                    Textarea::make('message')
                        ->label('Message')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),

                    Textarea::make('details')
                        ->label('Details (JSON)')
                        ->rows(10)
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
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable(),

                TextColumn::make('level')
                    ->label('Level')
                    ->badge()
                    ->sortable(),

                TextColumn::make('message')
                    ->label('Message')
                    ->wrap()
                    ->searchable()
                    ->limit(120),

                TextColumn::make('entity_type')
                    ->label('Entity')
                    ->toggleable()
                    ->sortable(),

                TextColumn::make('entity_id')
                    ->label('Entity ID')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('external_id')
                    ->label('External ID')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                CreateAction::make()->label('New log'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('level')
                    ->options([
                        'info' => 'Info',
                        'warning' => 'Warning',
                        'error' => 'Error',
                    ]),
            ]);
    }
}
