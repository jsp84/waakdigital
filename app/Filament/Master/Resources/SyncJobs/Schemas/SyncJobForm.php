<?php

namespace App\Filament\Master\Resources\SyncJobs\Schemas;

use App\Models\AdAccount;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SyncJobForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Job')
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
                        ->live(),

                    Select::make('ad_account_id')
                        ->label('Ad account')
                        ->nullable()
                        ->searchable()
                        ->preload()
                        ->options(function (callable $get) {
                            $platform = $get('platform');

                            $q = AdAccount::query()->with('hotel')->orderByDesc('id');

                            if ($platform) {
                                $q->where('platform', $platform);
                            }

                            return $q->get()->mapWithKeys(fn ($acc) => [
                                $acc->id => sprintf(
                                    '%s — %s — %s',
                                    $acc->hotel?->name ?? 'Hotel?',
                                    $acc->platform,
                                    $acc->account_id
                                ),
                            ])->toArray();
                        }),

                    Select::make('job_type')
                        ->label('Job type')
                        ->required()
                        ->options([
                            'pull_campaigns' => 'Pull campaigns',
                            'pull_metrics_daily' => 'Pull metrics daily',
                            'push_campaign' => 'Push campaign',
                            'push_ad_set' => 'Push ad set',
                            'push_ad' => 'Push ad',
                            'push_creative' => 'Push creative',
                            'push_assets' => 'Push assets',
                            'push_ad_creatives' => 'Push ad creatives',
                        ])
                        ->searchable(),

                    Select::make('status')
                        ->label('Status')
                        ->required()
                        ->options([
                            'queued' => 'Queued',
                            'running' => 'Running',
                            'success' => 'Success',
                            'failed' => 'Failed',
                        ])
                        ->default('queued'),

                    DateTimePicker::make('started_at')
                        ->label('Started at')
                        ->seconds(false)
                        ->nullable(),

                    DateTimePicker::make('finished_at')
                        ->label('Finished at')
                        ->seconds(false)
                        ->nullable(),
                ]),

            Section::make('Meta')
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
