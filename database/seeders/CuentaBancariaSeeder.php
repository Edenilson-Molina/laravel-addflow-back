<?php

namespace Database\Seeders;

use App\Models\CuentaBancaria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CuentaBancariaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cuentasBancarias = [
            ['numero_cuenta' => '123456789', 'saldo' => 1000000, 'banco_id' => 1, 'tipo_cuenta_id' => 1, 'creado_por' => 0],
            ['numero_cuenta' => '987654321', 'saldo' => 2000000, 'banco_id' => 2, 'tipo_cuenta_id' => 2, 'creado_por' => 0],
            ['numero_cuenta' => '123123123', 'saldo' => 3000000, 'banco_id' => 3, 'tipo_cuenta_id' => 3, 'creado_por' => 0],
            ['numero_cuenta' => '456456456', 'saldo' => 4000000, 'banco_id' => 4, 'tipo_cuenta_id' => 4, 'creado_por' => 0],
            ['numero_cuenta' => '789789789', 'saldo' => 5000000, 'banco_id' => 5, 'tipo_cuenta_id' => 5, 'creado_por' => 0],
        ];

        foreach ($cuentasBancarias as $cuentaBancaria) {
            CuentaBancaria::create($cuentaBancaria);
        }
    }
}
