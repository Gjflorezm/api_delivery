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
        Schema::create('paquetes', function (Blueprint $table) {
           $table->id();
            $table->foreignId('camionero_id')->constrained('camioneros')->onDelete('cascade');
            $table->foreignId('estado_id')->constrained('estados_paquetes')->onDelete('restrict');
            $table->string('direccion', 25);
            $table->timestamps();

            // Índices para consultas frecuentes
            $table->index('camionero_id');
            $table->index('estado_id');
            $table->index('created_at'); // Para ordenar por fecha de creación
            
            // Índice compuesto para consultas por camionero y estado
            $table->index(['camionero_id', 'estado_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paquetes');
    }
};
