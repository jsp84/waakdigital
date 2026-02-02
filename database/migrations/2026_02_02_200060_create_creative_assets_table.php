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
        Schema::create('creative_assets', function (Blueprint $table) {
            $table->id();

            // Relación con la creatividad
            $table->foreignId('creative_id')
                ->constrained('creatives')
                ->cascadeOnDelete();

            // Tipo de asset dentro de la creatividad
            // image | video | logo | text | headline | description | etc.
            $table->string('asset_type', 50);

            // Relación con imagen del hotel (si aplica)
            $table->foreignId('hotel_image_id')
                ->nullable()
                ->constrained('hotel_images')
                ->nullOnDelete();

            // Texto inline (para assets de texto)
            $table->text('text')->nullable();

            // Orden / prioridad dentro de la creatividad
            $table->integer('position')->default(0);

            // Metadata: crop, ratio, focal_point, variantes, etc.
            $table->jsonb('meta')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index(['creative_id', 'asset_type']);
            $table->index(['hotel_image_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creative_assets');
    }
};
