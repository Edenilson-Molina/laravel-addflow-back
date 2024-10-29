<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['tipo_flujo_id' => 1, 'nombre' => 'Ingresos por ventas', 'descripcion' => 'Ingresos obtenidos por ventas', 'creado_por' => 0],
            ['tipo_flujo_id' => 1, 'nombre' => 'Ingresos por servicios', 'descripcion' => 'Ingresos obtenidos por servicios', 'creado_por' => 0],
            ['tipo_flujo_id' => 2, 'nombre' => 'Gastos de personal', 'descripcion' => 'Gastos en personal', 'creado_por' => 0],
            ['tipo_flujo_id' => 2, 'nombre' => 'Gastos de servicios', 'descripcion' => 'Gastos en servicios', 'creado_por' => 0],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
