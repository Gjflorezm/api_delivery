<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class TipoMercanciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            ['tipo' => 'Electrónicos', 'created_at' => now(), 'updated_at' => now()],
            ['tipo' => 'Ropa y textiles', 'created_at' => now(), 'updated_at' => now()],
            ['tipo' => 'Alimentos perecederos', 'created_at' => now(), 'updated_at' => now()],
            ['tipo' => 'Medicamentos', 'created_at' => now(), 'updated_at' => now()],
            ['tipo' => 'Documentos', 'created_at' => now(), 'updated_at' => now()],
            ['tipo' => 'Materiales de construcción', 'created_at' => now(), 'updated_at' => now()],
            ['tipo' => 'Productos químicos', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('tipo_mercancia')->insert($tipos);
    }
}
