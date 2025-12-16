<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('camioneros', function (Blueprint $table) {
            $table->id();
            $table->string('documento', 10);
            $table->string('nombre', 45);
            $table->string('apellido', 45);
            $table->date('fecha_nacimiento');
            $table->string('licencia', 10);
            $table->string('telefono', 15);
            $table->timestamps();

            // Índices únicos
            $table->unique('documento');
            $table->unique('licencia');
            
            // Índices para búsquedas frecuentes
            $table->index(['nombre', 'apellido']);
            $table->index('telefono');
        });
    }

    public function down()
    {
        Schema::dropIfExists('camioneros');
    }
};