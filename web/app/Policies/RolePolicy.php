<?php

namespace App\Policies;

class RolePolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'role';
    }
}
