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
        Schema::create('ad_campaigns', function (Blueprint $table) {
            $table->id();

            // Relación con la cuenta publicitaria
            $table->foreignId('ad_account_id')
                ->constrained('ad_accounts')
                ->cascadeOnDelete();

            // Nombre interno
            $table->string('name');

            // Estado lógico (independiente de la plataforma)
            $table->string('status', 30)->default('draft');
            // draft | active | paused | archived

            // Objetivo de la campaña (lead, bookings, traffic, etc.)
            $table->string('objective')->nullable();

            // Fechas
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Presupuestos (micros para unificar Google/Meta/etc.)
            $table->bigInteger('daily_budget_micros')->nullable();
            $table->bigInteger('total_budget_micros')->nullable();

            // Estrategia de puja (texto libre, cada plataforma lo mapea)
            $table->string('bid_strategy')->nullable();

            // Targeting normalizado (lo que entiende vuestro sistema)
            $table->jsonb('targeting')->nullable();

            // Metadata específica de plataforma (settings raros, flags, etc.)
            $table->jsonb('meta')->nullable();

            // IDs externos por plataforma (campaign_id, etc.)
            $table->jsonb('external')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index(['ad_account_id', 'status']);
            $table->index(['objective']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_campaigns');
    }
};
