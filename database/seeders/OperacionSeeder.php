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
            [ 'cuenta_bancaria_id' => 2, 'categoria_id' => 1, 'monto' => 2000, 'descripcion' => 'Pago de transporte', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 2, 'categoria_id' => 2, 'monto' => 1000, 'descripcion' => 'Compra de inmueble', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 3, 'categoria_id' => 1, 'monto' => 3000, 'descripcion' => 'Pago de servicios', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 3, 'categoria_id' => 2, 'monto' => 1500, 'descripcion' => 'Compra de mobiliario', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 4, 'categoria_id' => 1, 'monto' => 4000, 'descripcion' => 'Pago de impuestos', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 4, 'categoria_id' => 2, 'monto' => 2000, 'descripcion' => 'Compra de vehículo', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 5, 'categoria_id' => 1, 'monto' => 5000, 'descripcion' => 'Pago de alquiler', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 5, 'categoria_id' => 2, 'monto' => 2500, 'descripcion' => 'Compra de maquinaria', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 2, 'categoria_id' => 1, 'monto' => 6000, 'descripcion' => 'Pago de seguros', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 2, 'categoria_id' => 2, 'monto' => 3000, 'descripcion' => 'Compra de equipos', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 4, 'categoria_id' => 1, 'monto' => 7000, 'descripcion' => 'Pago de publicidad', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 4, 'categoria_id' => 2, 'monto' => 3500, 'descripcion' => 'Compra de software', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 1, 'categoria_id' => 1, 'monto' => 8000, 'descripcion' => 'Pago de alquiler', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 1, 'categoria_id' => 2, 'monto' => 4000, 'descripcion' => 'Compra de licencias', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 3, 'categoria_id' => 1, 'monto' => 9000, 'descripcion' => 'Pago de servicios', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 3, 'categoria_id' => 2, 'monto' => 4500, 'descripcion' => 'Compra de dominios', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 5, 'categoria_id' => 1, 'monto' => 10000, 'descripcion' => 'Pago de nómina', 'creado_por' => 0 ],
            [ 'cuenta_bancaria_id' => 5, 'categoria_id' => 2, 'monto' => 5000, 'descripcion' => 'Compra de insumos', 'creado_por' => 0 ],
        ];

        foreach ($operaciones as $operacion) {
            Operacion::create($operacion);
        }
    }
}
