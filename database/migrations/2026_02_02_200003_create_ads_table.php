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
        Schema::create('ads', function (Blueprint $table) {
            $table->id();

            // Relación con el grupo / ad set
            $table->foreignId('ad_set_id')
                ->constrained('ad_sets')
                ->cascadeOnDelete();

            // Nombre interno del anuncio
            $table->string('name');

            // Estado lógico del anuncio
            $table->string('status', 30)->default('draft');
            // draft | active | paused | archived | rejected

            // Tipo de anuncio (image, video, responsive, carousel, etc.)
            $table->string('type', 50)->nullable();

            // Metadata específica por plataforma
            $table->jsonb('meta')->nullable();

            // IDs externos / estado en plataforma
            $table->jsonb('external')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index(['ad_set_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
