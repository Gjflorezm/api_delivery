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
        Schema::create('camioneros_camiones', function (Blueprint $table) {
             $table->id();
            $table->foreignId('camionero_id')->constrained('camioneros')->onDelete('cascade');
            $table->foreignId('camion_id')->constrained('camiones')->onDelete('cascade');
            $table->timestamps();

            // Evitar duplicados (un camionero no puede estar asignado al mismo camión dos veces)
            $table->unique(['camionero_id', 'camion_id']);
            
            // Índices para consultas frecuentes
            $table->index('camionero_id');
            $table->index('camion_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camioneros_camiones');
    }
};
