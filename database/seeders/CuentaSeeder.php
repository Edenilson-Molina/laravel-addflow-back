<?php

namespace Database\Seeders;

use App\Models\Cuenta;
use Illuminate\Database\Seeder;

class CuentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cuentas = [
            [
                'nombre' => 'Caja chica', 
                'tipo_cuenta_id' => 2, 
                'saldo_inicial' => 200.00, 
                'created_by' => 1
            ],
            [
                'nombre' => 'Cuenta de ahorro', 
                'tipo_cuenta_id' => 1, 
                'banco_id' => 1,
                'saldo_inicial' => 500.00, 
                'created_by' => 1
            ],
            [
                'nombre' => 'Cuenta corriente', 
                'tipo_cuenta_id' => 1,
                'banco_id' => 2, 
                'saldo_inicial' => 1000.00, 
                'created_by' => 1
            ],
        ];

        foreach ($cuentas as $cuenta) {
            Cuenta::create($cuenta);
        }
    }
}
