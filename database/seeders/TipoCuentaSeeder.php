<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\TipoCuenta;

class TipoCuentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiposCuentas = [
            ['nombre' => 'Cuenta de ahorros', 'creado_por' => 0],
            ['nombre' => 'Cuenta corriente', 'creado_por' => 0],
            ['nombre' => 'Cuenta de nómina', 'creado_por' => 0],
            ['nombre' => 'Cuenta de ahorros programados', 'creado_por' => 0],
            ['nombre' => 'Cuenta de ahorros a la mano', 'creado_por' => 0],
        ];

        foreach ($tiposCuentas as $tipoCuenta) {
            TipoCuenta::create($tipoCuenta);
        }
    }
}
