<?php

namespace Database\Seeders;

use App\Models\Banco;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BancoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bancos = [
            [
                'nombre' => 'Banco Agricola', 
                'created_by' => 1
            ],
            [
                'nombre' => 'Banco Davivienda', 
                'created_by' => 1
            ],
            [
                'nombre' => 'Banco Promerica', 
                'created_by' => 1
            ],
            [
                'nombre' => 'Banco Cuscatlan', 
                'created_by' => 1
            ],
            [
                'nombre' => 'Banco de America Central', 
                'created_by' => 1
            ],
        ];

        foreach ($bancos as $banco) {
            Banco::create($banco);
        }
    }
}
