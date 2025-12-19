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
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('type');// Tipo de equipo (e.g., laptop, desktop, tablet, impresora)
            $table->string('brand')->nullable();// Marca del equipo
            $table->string('model')->nullable();
            $table->text('issue_description');  // Descripción del problema
            $table->foreignId('client_id')->references('id')->on('clients')->onDelete('cascade'); // Relación con la tabla de clientes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
