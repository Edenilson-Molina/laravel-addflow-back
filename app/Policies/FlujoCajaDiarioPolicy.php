<?php

namespace App\Policies;

use App\Models\User;

class FlujoCajaDiarioPolicy
{
    /**
     * Create a new policy instance.
     */

    public function viewAny(User|null $user): bool
    {
        return true;
    }

    public function view(User|null $user): bool
    {
        return true;
    }

    public function create(User|null $user): bool
    {
        return true;
    }

    public function update(User|null $user): bool
    {
        return true;
    }

    public function delete(User|null $user): bool
    {
        return true;
    }
    public function __construct()
    {
        //
    }
}
