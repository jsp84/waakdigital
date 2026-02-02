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
        Schema::create('ad_creative', function (Blueprint $table) {

            $table->foreignId('ad_id')
                ->constrained('ads')
                ->cascadeOnDelete();

            $table->foreignId('creative_id')
                ->constrained('creatives')
                ->cascadeOnDelete();

            // Opcional pero muy útil:
            // Permite activar/desactivar creatividades por ad
            $table->boolean('is_active')->default(true);

            // Metadata por relación (ej: peso, prioridad, notes)
            $table->jsonb('meta')->nullable();

            // Clave compuesta
            $table->primary(['ad_id', 'creative_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_creative');
    }
};
