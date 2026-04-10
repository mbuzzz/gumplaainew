<?php

namespace App\Policies;

class DepartmentPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'department';
    }
}
