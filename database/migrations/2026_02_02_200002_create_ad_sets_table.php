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
        Schema::create('ad_sets', function (Blueprint $table) {
            $table->id();

            // Relación con campaña
            $table->foreignId('ad_campaign_id')
                ->constrained('ad_campaigns')
                ->cascadeOnDelete();

            // Nombre interno
            $table->string('name');

            // Estado lógico
            $table->string('status', 30)->default('draft');
            // draft | active | paused | archived

            // Fechas
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Presupuesto / puja a nivel de grupo
            $table->bigInteger('daily_budget_micros')->nullable();
            $table->bigInteger('bid_micros')->nullable();

            // Ubicaciones / placements (feeds, search, display, stories, etc.)
            $table->jsonb('placements')->nullable();

            // Targeting específico del grupo
            $table->jsonb('targeting')->nullable();

            // Metadata específica por plataforma
            $table->jsonb('meta')->nullable();

            // IDs externos (ad_group_id, adset_id, etc.)
            $table->jsonb('external')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index(['ad_campaign_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_sets');
    }
};
