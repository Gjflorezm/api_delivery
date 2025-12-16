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
        Schema::create('detalles_paquetes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paquete_id')->constrained('paquetes')->onDelete('cascade');
            $table->foreignId('tipo_mercancia_id')->constrained('tipo_mercancia')->onDelete('restrict');
            $table->string('dimension', 45);
            $table->string('peso', 45);
            $table->date('fecha_entrega');
            $table->timestamps();

            // Índices para consultas frecuentes
            $table->index('paquete_id');
            $table->index('tipo_mercancia_id');
            $table->index('fecha_entrega'); // Para consultas por fechas de entrega
            
            // Índice compuesto para consultas complejas
            $table->index(['paquete_id', 'tipo_mercancia_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalles_paquetes');
    }
};
