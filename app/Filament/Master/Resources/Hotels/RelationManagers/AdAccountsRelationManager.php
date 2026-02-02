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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AdAccountsRelationManager extends RelationManager
{
    protected static string $relationship = 'adAccounts';

    protected static ?string $title = 'Ad Accounts';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Ad account')
                ->columns(2)
                ->schema([
                    Select::make('platform')
                        ->label('Platform')
                        ->required()
                        ->options([
                            'google_ads' => 'Google Ads',
                            'meta_ads' => 'Meta Ads',
                            'microsoft_ads' => 'Microsoft Ads',
                        ])
                        ->searchable()
                        ->live()
                        ->afterStateUpdated(fn ($set) => $set('ad_connection_id', null)),

                    Select::make('ad_connection_id')
                        ->label('Connection')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->helperText('Conexión (OAuth/tokens) que usaremos para operar esta cuenta.')
                        ->options(function (callable $get) {
                            $platform = $get('platform');

                            if (! $platform) {
                                return [];
                            }

                            return \App\Models\AdConnection::query()
                                ->where('platform', $platform)
                                ->orderBy('label')
                                ->pluck('label', 'id')
                                ->toArray();
                        }),

                    TextInput::make('account_id')
                        ->label('Account ID')
                        ->required()
                        ->maxLength(120),

                    TextInput::make('manager_account_id')
                        ->label('Manager / Parent ID')
                        ->maxLength(120)
                        ->nullable()
                        ->helperText('MCC / Business Manager / etc.'),

                    TextInput::make('name')
                        ->label('Name (optional)')
                        ->maxLength(255)
                        ->nullable(),

                    TextInput::make('currency')
                        ->label('Currency')
                        ->maxLength(10)
                        ->nullable(),

                    TextInput::make('timezone')
                        ->label('Timezone')
                        ->maxLength(64)
                        ->nullable(),

                    Select::make('status')
                        ->label('Status')
                        ->required()
                        ->options([
                            'active' => 'Active',
                            'paused' => 'Paused',
                            'disconnected' => 'Disconnected',
                        ])
                        ->default('active'),

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('platform')
                    ->label('Platform')
                    ->badge()
                    ->sortable(),

                TextColumn::make('account_id')
                    ->label('Account ID')
                    ->searchable()
                    ->copyable()
                    ->sortable(),

                TextColumn::make('connection.label')
                    ->label('Connection')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
