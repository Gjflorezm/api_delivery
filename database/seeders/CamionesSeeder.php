<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CamionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $camiones = [
            ['placa' => 'ABC123', 'modelo' => 'Volvo FH', 'created_at' => now(), 'updated_at' => now()],
            ['placa' => 'DEF456', 'modelo' => 'Scania R', 'created_at' => now(), 'updated_at' => now()],
            ['placa' => 'GHI789', 'modelo' => 'MAN TGX', 'created_at' => now(), 'updated_at' => now()],
            ['placa' => 'JKL012', 'modelo' => 'Mercedes', 'created_at' => now(), 'updated_at' => now()],
            ['placa' => 'MNO345', 'modelo' => 'Iveco S', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('camiones')->insert($camiones);
    }
}
