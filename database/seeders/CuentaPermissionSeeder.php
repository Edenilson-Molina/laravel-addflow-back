<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CuentaPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cuentaPermissions = collect([
            [
                "name" => "cuenta.index",
                "guard_name" => "api"
            ],
            [
                "name" => "cuenta.show",
                "guard_name" => "api"
            ],
            [
                "name" => "cuenta.store",
                "guard_name" => "api"
            ],
            [
                "name" => "cuenta.update",
                "guard_name" => "api"
            ],
            [
                "name" => "cuenta.destroy",
                "guard_name" => "api"
            ],
        ]);

        Permission::insert($cuentaPermissions->toArray());
        
        $admin = Role::findByName('Administrador');
        $admin->givePermissionTo($cuentaPermissions->pluck('name'));
    }
}
