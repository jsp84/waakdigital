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
        Schema::create('ad_connections', function (Blueprint $table) {
            $table->id();

            // De quién es la conexión (en tu caso, el panel master / agencia)
            $table->string('owner_key', 50)->default('waak')->index();

            $table->string('platform', 50);
            $table->string('label');

            $table->string('status', 30)->default('connected');

            // Identidad del proveedor que autorizó (sub/user id/email si lo tienes)
            $table->string('external_subject', 150)->nullable();

            // Para refrescos/alertas
            $table->timestamp('expires_at')->nullable();

            $table->jsonb('credentials')->nullable();
            $table->jsonb('meta')->nullable();

            $table->timestamps();

            $table->index(['platform', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_connections');
    }
};
