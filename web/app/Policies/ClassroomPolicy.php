<?php

namespace App\Policies;

class ClassroomPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'classroom';
    }
}
