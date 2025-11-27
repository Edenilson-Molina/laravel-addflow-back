<?php

namespace Database\Seeders;

use App\Enums\PermissionEnum;
use App\Enums\RolesEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => RolesEnum::ROL_ADMIN,
                'permissions' => PermissionEnum::cases()
            ],
            [
                'name' => RolesEnum::ROL_TACTICO,
                'permissions' => [
                    PermissionEnum::VIEW_ROLES,
                    PermissionEnum::VIEW_USERS,
                ]
            ],
            [
                'name' => RolesEnum::ROL_OPERADOR,
                'permissions' => [
                    PermissionEnum::REGISTER_TRANSACTION,
                ]
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::create(['name' => $roleData['name']]);

            foreach ($roleData['permissions'] as $permission) {
                $role->givePermissionTo($permission->value);
            }
        }
    }
}
