<?php

namespace Database\Seeders;

use App\Models\FlujoCajaDiario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FlujoCajaDiarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FlujoCajaDiario::create([
            'ingresos_totales' => 0,
            'egresos_totales' => 0,
            'saldo_inicial' => 0,
            'saldo_final' => 0,
            'nota' => 'Saldo historico',
            'created_by' => 1,
            'created_at' => now()->subDay(),
        ]);
    }
}
