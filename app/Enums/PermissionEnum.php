<?php
namespace App\Enums;

enum PermissionEnum: string
{

    case REGISTER_TRANSACTION = 'REGISTER_TRANSACTION';

    case VIEW_USERS = 'VIEW_USERS';
    case EDIT_USERS = 'EDIT_USERS';
    case DELETE_USERS = 'DELETE_USERS';
    case CREATE_USERS = 'CREATE_USERS';

    case VIEW_ROLES = 'VIEW_ROLES';
    case EDIT_ROLES = 'EDIT_ROLES';
    case DELETE_ROLES = 'DELETE_ROLES';
    case CREATE_ROLES = 'CREATE_ROLES';
}