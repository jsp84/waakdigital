<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ad_daily_metrics', function (Blueprint $table) {
            $table->id();

            // Día del snapshot
            $table->date('date');

            // Plataforma (google_ads, meta_ads, etc.)
            $table->string('platform', 50);

            // Cuenta publicitaria
            $table->foreignId('ad_account_id')
                ->constrained('ad_accounts')
                ->cascadeOnDelete();

            // Nivel al que pertenece la métrica
            // campaign | ad_set | ad
            $table->string('level', 20);

            // ID local de la entidad (campaign.id, ad_set.id, ad.id)
            $table->unsignedBigInteger('entity_id');

            // ID externo en la plataforma (por debug / reconciliación)
            $table->string('external_id', 150)->nullable();

            // Métricas básicas
            $table->bigInteger('impressions')->default(0);
            $table->bigInteger('clicks')->default(0);
            $table->bigInteger('spend_micros')->default(0);

            $table->bigInteger('conversions')->default(0);
            $table->bigInteger('revenue_micros')->nullable();

            // Métricas calculadas / breakdowns
            $table->jsonb('meta')->nullable();

            $table->timestamps();

            // Evita duplicados diarios
            $table->unique([
                'date',
                'platform',
                'ad_account_id',
                'level',
                'entity_id'
            ]);

            // Índices para reporting
            $table->index(['date', 'platform']);
            $table->index(['ad_account_id', 'level']);
            $table->index(['level', 'entity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_daily_metrics');
    }
};
