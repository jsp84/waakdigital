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
        Schema::create('creatives', function (Blueprint $table) {
            $table->id();

            // La creatividad se crea en el contexto de un hotel (reutilizable en varias campañas/cuentas)
            $table->foreignId('hotel_id')
                ->constrained()
                ->cascadeOnDelete();

            // Nombre interno (para UI)
            $table->string('name');

            // Tipo/formato lógico
            // image | video | carousel | responsive | text_only | etc.
            $table->string('type', 50)->default('image');

            // Campos comunes de copy
            $table->string('headline')->nullable();
            $table->string('headline_2')->nullable();     // opcional (Google RSA / variantes)
            $table->string('headline_3')->nullable();     // opcional
            $table->text('description')->nullable();
            $table->text('primary_text')->nullable();     // típico Meta
            $table->string('call_to_action', 50)->nullable();

            // Landing
            $table->text('landing_url')->nullable();

            // Extra: variantes, reglas, textos alternativos, etc.
            $table->jsonb('meta')->nullable();

            // Estado interno
            $table->string('status', 30)->default('draft');
            // draft | ready | archived

            $table->timestamps();

            $table->index(['hotel_id', 'type']);
            $table->index(['hotel_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creatives');
    }
};
