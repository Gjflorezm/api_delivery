<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class PaquetesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       for ($i = 1; $i <= 10; $i++) {
            $paqueteId = DB::table('paquetes')->insertGetId([
                'camionero_id' => rand(1, 3),
                'estado_id' => rand(1, 5),
                'direccion' => 'Calle ' . $i . ' #123-45',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Crear detalles para cada paquete
            DB::table('detalles_paquetes')->insert([
                'paquete_id' => $paqueteId,
                'tipo_mercancia_id' => rand(1, 7),
                'dimension' => rand(10, 100) . 'x' . rand(10, 100) . 'x' . rand(10, 100) . ' cm',
                'peso' => rand(1, 50) . ' kg',
                'fecha_entrega' => now()->addDays(rand(1, 30)),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
