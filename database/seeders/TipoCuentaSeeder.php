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
            ['nombre' => 'Banco', 'created_by' => 1],
            ['nombre' => 'Efectivo', 'created_by' => 1],
        ];

        foreach ($tiposCuentas as $tipoCuenta) {
            TipoCuenta::create($tipoCuenta);
        }
    }
}
