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
        Schema::create('ad_accounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hotel_id')
                ->constrained()
                ->cascadeOnDelete();

            // google_ads | meta_ads | microsoft_ads | tiktok_ads | etc.
            $table->string('platform', 50);

            // ID externo de la cuenta (customer_id, act_id, etc.)
            $table->string('account_id', 120);

            // Manager / Parent (MCC, Business Manager, etc.)
            $table->string('manager_account_id', 120)->nullable();

            // Nombre amigable (opcional, traído de API)
            $table->string('name')->nullable();

            // Datos comunes que suelen existir en todas
            $table->string('currency', 10)->nullable();
            $table->string('timezone', 64)->nullable();

            // Estado de la cuenta en vuestro sistema
            $table->string('status', 30)->default('active');
            // active | paused | disconnected

            $table->boolean('is_active')->default(true);

            // Metadatos específicos por plataforma (scopes, flags, etc.)
            $table->jsonb('meta')->nullable();

            // IDs externos adicionales / datos de enlace por plataforma
            $table->jsonb('external')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index(['hotel_id', 'platform']);
            $table->index(['platform', 'account_id']);

            // Unicidad recomendada (cuenta única por plataforma dentro del hotel)
            $table->unique(['hotel_id', 'platform', 'account_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_accounts');
    }
};
