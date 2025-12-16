<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class EstadosPaquetesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            ['estado' => 'Pendiente', 'created_at' => now(), 'updated_at' => now()],
            ['estado' => 'En tránsito', 'created_at' => now(), 'updated_at' => now()],
            ['estado' => 'En destino', 'created_at' => now(), 'updated_at' => now()],
            ['estado' => 'Entregado', 'created_at' => now(), 'updated_at' => now()],
            ['estado' => 'Cancelado', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('estados_paquetes')->insert($estados);
    }

}
