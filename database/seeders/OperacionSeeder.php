<?php

namespace Database\Seeders;

use App\Models\Operacion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OperacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operaciones = [
            [ 'cuenta_bancaria_id' => 1, 'categoria_id' => 1, 'monto' => 1000, 'descripcion' => 'Pago de nómina', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 1, 'categoria_id' => 2, 'monto' => 500, 'descripcion' => 'Compra de insumos', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 2, 'categoria_id' => 1, 'monto' => 2000, 'descripcion' => 'Pago de nómina', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 2, 'categoria_id' => 2, 'monto' => 1000, 'descripcion' => 'Compra de insumos', 'creado_por' => 0 ],
        ];

        foreach ($operaciones as $operacion) {
            Operacion::create($operacion);
        }
    }
}
