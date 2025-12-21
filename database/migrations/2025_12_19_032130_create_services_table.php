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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->references('id')->on('equipment')->onDelete('cascade'); // Relación con la tabla de equipos
            $table->string('description'); // Descripción del servicio realizado
            $table->text('details')->nullable(); // Detalles adicionales del servicio
            $table->unsignedInteger('price')->nullable(); // Precio del servicio
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
