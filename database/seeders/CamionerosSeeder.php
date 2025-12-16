<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CamionerosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    
public function run(): void
    {
        $camioneros = [
            [
                'documento' => '12345678',
                'nombre' => 'Juan Carlos',
                'apellido' => 'Pérez García',
                'fecha_nacimiento' => '1985-03-15',
                'licencia' => 'C1234567',
                'telefono' => '3001234567',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'documento' => '87654321',
                'nombre' => 'María Elena',
                'apellido' => 'Rodríguez López',
                'fecha_nacimiento' => '1978-07-22',
                'licencia' => 'C2345678',
                'telefono' => '3009876543',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'documento' => '11223344',
                'nombre' => 'Carlos Alberto',
                'apellido' => 'Gómez Hernández',
                'fecha_nacimiento' => '1990-11-10',
                'licencia' => 'C3456789',
                'telefono' => '3005551234',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('camioneros')->insert($camioneros);
    }
}
