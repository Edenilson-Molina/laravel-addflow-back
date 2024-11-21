<?php

namespace Database\Seeders;

use App\Models\Transaccion;
use Illuminate\Database\Seeder;

class TransaccionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transacciones = [
            [
                'descripcion' => 'Pago de luz',
                'monto' => 50,
                'cuenta_id' => 1,
                'categoria_id' => 1,
                'remitido_a' => 'CAESS',
                'created_by' => 1
            ],
            [
                'descripcion' => 'Pago de agua',
                'monto' => 30,
                'cuenta_id' => 1,
                'categoria_id' => 1,
                'remitido_a' => 'ANDA',
                'created_by' => 1
            ],
            [
                'descripcion' => 'Compra de utiles',
                'monto' => 20,
                'cuenta_id' => 1,
                'categoria_id' => 2,
                'remitido_a' => 'Papeleria el Lápiz',
                'created_by' => 1
            ],
            [
                'descripcion' => 'Pago de alquiler',
                'monto' => 200,
                'cuenta_id' => 1,
                'categoria_id' => 3,
                'remitido_a' => 'Propietario',
                'created_by' => 1
            ],
            [
                'descripcion' => 'Venta de producto',
                'monto' => 500,
                'cuenta_id' => 2,
                'categoria_id' => 4,
                'remitido_a' => 'Super Selectos',
                'created_by' => 1
            ],
        ];

        foreach ($transacciones as $transaccion) {
            Transaccion::create($transaccion);
        }
    }
}
