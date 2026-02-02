<?php

namespace App\Filament\Master\Resources\AdConnections\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdConnectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Connection')
                ->columns(2)
                ->schema([
                    Select::make('platform')
                        ->label('Platform')
                        ->required()
                        ->options([
                            'google_ads' => 'Google Ads',
                            'meta_ads' => 'Meta Ads',
                            'microsoft_ads' => 'Microsoft Ads',
                            'tiktok_ads' => 'TikTok Ads',
                        ])
                        ->searchable(),

                    TextInput::make('label')
                        ->label('Label')
                        ->required()
                        ->maxLength(255)
                        ->helperText('Nombre interno para identificar esta conexión (ej: "Google Waak", "Meta Agencia").'),

                    Select::make('status')
                        ->label('Status')
                        ->required()
                        ->options([
                            'connected' => 'Connected',
                            'expired' => 'Expired',
                            'error' => 'Error',
                            'revoked' => 'Revoked',
                        ])
                        ->default('connected'),

                    DateTimePicker::make('expires_at')
                        ->label('Expires at')
                        ->seconds(false)
                        ->nullable()
                        ->helperText('Opcional. Útil para mostrar caducidad / refrescos.'),

                    TextInput::make('external_subject')
                        ->label('External subject')
                        ->maxLength(150)
                        ->nullable()
                        ->helperText('ID/subject del usuario que autorizó (si lo guardas).'),
                ]),

            // Mantener estos campos pero “escondidos” por defecto para no ensuciar la UI
            Section::make('Advanced')
                ->collapsed()
                ->schema([
                    Textarea::make('credentials')
                        ->label('Credentials (JSON)')
                        ->rows(8)
                        ->nullable()
                        ->helperText('En producción: no editar manualmente. Se rellena vía OAuth / API.')
                        ->dehydrateStateUsing(fn ($state) => $state ? json_decode($state, true) : null)
                        ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null),

                    Textarea::make('meta')
                        ->label('Meta (JSON)')
                        ->rows(8)
                        ->nullable()
                        ->dehydrateStateUsing(fn ($state) => $state ? json_decode($state, true) : null)
                        ->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : null),
                ]),
        ]);
    }
}
