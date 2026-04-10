<?php

namespace App\Policies;

class SemesterPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'semester';
    }
}
