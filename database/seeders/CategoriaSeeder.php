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
            [
                'nombre' => 'Luz y agua',
                'descripcion' => 'Gastos de luz y agua',
                'estado' => 1,
                'es_entrada' => 0,
                'created_by' => 1
            ],
            [
                'nombre' => 'Papeleria y utiles',
                'descripcion' => 'Gastos de papeleria y utiles',
                'estado' => 1,
                'es_entrada' => 0,
                'created_by' => 1
            ],
            [
                'nombre' => 'Alquiler',
                'descripcion' => 'Gastos de alquiler',
                'estado' => 1,
                'es_entrada' => 0,
                'created_by' => 1
            ],
            [
                'nombre' => 'Ventas',
                'descripcion' => 'Ingresos por ventas',
                'estado' => 1,
                'es_entrada' => 1,
                'created_by' => 1
            ]
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
