<?php

namespace App\Policies;

class TeacherProfilePolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'teacher';
    }
}
