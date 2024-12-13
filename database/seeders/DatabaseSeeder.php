<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            TipoCuentaSeeder::class,
            BancoSeeder::class,
            CuentaSeeder::class,
            CategoriaSeeder::class,
            TransaccionSeeder::class,
            FlujoCajaDiarioSeeder::class,
        ]);
    }
}
