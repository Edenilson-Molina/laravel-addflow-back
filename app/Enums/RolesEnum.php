<?php
namespace App\Enums;

enum RolesEnum: string
{
    case ROL_OPERADOR = 'Operador';
    case ROL_TACTICO = 'Tactico';
    case ROL_ADMIN = 'Administrador';

    public static function getAllValues(): array
    {
        return array_column(RolesEnum::cases(), 'value');
    }
}