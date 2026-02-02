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
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();

            // Job al que pertenece este log
            $table->foreignId('sync_job_id')
                ->constrained('sync_jobs')
                ->cascadeOnDelete();

            // Nivel del log
            $table->string('level', 20)->default('info');
            // info | warning | error

            // Entidad afectada (si aplica)
            // campaign | ad_set | ad | creative | asset | account | etc.
            $table->string('entity_type', 50)->nullable();

            // ID local de la entidad
            $table->unsignedBigInteger('entity_id')->nullable();

            // ID externo en la plataforma
            $table->string('external_id', 150)->nullable();

            // Mensaje humano
            $table->text('message');

            // Detalles técnicos (payload API, stacktrace, codes, etc.)
            $table->jsonb('details')->nullable();

            $table->timestamps();

            // Índices útiles
            $table->index(['sync_job_id', 'level']);
            $table->index(['entity_type', 'entity_id']);
            $table->index(['external_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
    }
};
