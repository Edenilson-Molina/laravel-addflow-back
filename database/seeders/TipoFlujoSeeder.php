<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoFlujo;

class TipoFlujoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiposFlujos = [
            ['nombre' => 'Flujo sobre ingresos', 'descripcion' => 'Se detallan los ingresos obtenidos', 'creado_por' => 0],
            ['nombre' => 'Flujo sobre egresos', 'descripcion' => 'Se detallan los egresos obtenidos', 'creado_por' => 0],
        ];

        foreach ($tiposFlujos as $tipoFlujo) {
            TipoFlujo::create($tipoFlujo);
        }
    }
}
