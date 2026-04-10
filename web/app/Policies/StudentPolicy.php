<?php

namespace App\Policies;

class StudentPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'student';
    }
}
