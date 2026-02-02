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
        Schema::create('platform_assets', function (Blueprint $table) {
            $table->id();

            // Cuenta publicitaria donde existe este asset (Meta account, Google customer, etc.)
            $table->foreignId('ad_account_id')
                ->constrained('ad_accounts')
                ->cascadeOnDelete();

            // Plataforma (redundante pero útil para filtrar rápido sin joins)
            $table->string('platform', 50);

            // Qué tipo de asset es en plataforma
            // image | video | text | logo | headline | description | etc.
            $table->string('kind', 50);

            // Fuente: imagen del hotel (muy común)
            $table->foreignId('hotel_image_id')
                ->nullable()
                ->constrained('hotel_images')
                ->nullOnDelete();

            // Fuente alternativa: asset específico de una creative (headlines/textos/variantes)
            $table->foreignId('creative_asset_id')
                ->nullable()
                ->constrained('creative_assets')
                ->nullOnDelete();

            // ID del asset en la plataforma (lo que devuelve la API)
            $table->string('external_asset_id', 150);

            // Estado del asset en la plataforma
            $table->string('status', 30)->default('uploaded');
            // uploaded | approved | rejected | error | deleted

            // Detalles por plataforma (policy summary, preview_url, rejection reasons, etc.)
            $table->jsonb('meta')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index(['ad_account_id', 'platform', 'kind']);
            $table->index(['hotel_image_id']);
            $table->index(['creative_asset_id']);
            $table->index(['platform', 'external_asset_id']);

            // Evita duplicados típicos:
            // - el mismo external_asset_id no debería repetirse por plataforma+cuenta
            $table->unique(['ad_account_id', 'platform', 'external_asset_id']);

            // Evita “subir la misma imagen 20 veces” por accidente:
            // Si hay hotel_image_id, solo uno por cuenta+plataforma+knd+imagen
            // (OJO: esto es opcional pero suele ahorrar dinero/caos)
            $table->unique(['ad_account_id', 'platform', 'kind', 'hotel_image_id'], 'uniq_platform_asset_image')
                ->whereNotNull('hotel_image_id');

            // Igual para creative_asset_id (texto/headline/…)
            $table->unique(['ad_account_id', 'platform', 'kind', 'creative_asset_id'], 'uniq_platform_asset_creative_asset')
                ->whereNotNull('creative_asset_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_assets');
    }
};
