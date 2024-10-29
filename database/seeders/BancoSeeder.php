<?php

namespace Database\Seeders;

use App\Models\Banco;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BancoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bancos = [
            ['nombre' => 'Banco de Bogotá', 'creado_por' => 0],
            ['nombre' => 'Banco de Occidente', 'creado_por' => 0],
            ['nombre' => 'Banco de la República', 'creado_por' => 0],
            ['nombre' => 'Banco de la Nación', 'creado_por' => 0],
            ['nombre' => 'Banco de la República Oriental del Uruguay', 'creado_por' => 0],
        ];

        foreach ($bancos as $banco) {
            Banco::create($banco);
        }
    }
}
