<?php

namespace App\Policies;

class PermissionPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'permission';
    }
}
