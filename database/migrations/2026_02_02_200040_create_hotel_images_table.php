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
        Schema::create('hotel_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hotel_id')
                ->constrained()
                ->cascadeOnDelete();

            // URL pública de la imagen (CDN / S3 / Cloudinary)
            $table->text('url');

            // Rol principal de la imagen dentro del hotel
            // ej: logo, cover, room, exterior, ad_source
            $table->string('tag', 50)->index();

            // Metadata técnica (muy útil para ads)
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->integer('size_bytes')->nullable();

            // Control de estado
            $table->boolean('is_active')->default(true);

            // Para ordenar galerías / prioridades
            $table->integer('position')->default(0);

            // Metadata libre (crop, focus point, copyright, etc.)
            $table->jsonb('meta')->nullable();

            $table->timestamps();

            // Índices habituales
            $table->index(['hotel_id', 'is_active']);
            $table->index(['hotel_id', 'tag']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_images');
    }
};
