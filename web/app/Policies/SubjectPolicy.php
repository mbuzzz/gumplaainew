<?php

namespace App\Policies;

class SubjectPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'subject';
    }
}
