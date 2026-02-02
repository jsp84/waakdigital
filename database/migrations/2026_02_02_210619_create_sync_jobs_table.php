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
        Schema::create('sync_jobs', function (Blueprint $table) {
            $table->id();

            // Plataforma contra la que se ejecuta el job
            // google_ads | meta_ads | microsoft_ads | etc.
            $table->string('platform', 50);

            // Cuenta publicitaria afectada (si aplica)
            $table->foreignId('ad_account_id')
                ->nullable()
                ->constrained('ad_accounts')
                ->nullOnDelete();

            // Tipo de job
            // pull_campaigns | push_campaign | push_creative | pull_metrics | etc.
            $table->string('job_type', 50);

            // Estado del job
            $table->string('status', 30)->default('queued');
            // queued | running | success | failed

            // Tiempos reales de ejecución
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            // Contexto / parámetros / errores globales
            $table->jsonb('meta')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index(['platform', 'job_type']);
            $table->index(['ad_account_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sync_jobs');
    }
};
