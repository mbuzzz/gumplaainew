<?php

namespace App\Policies;

class ClassLevelPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'class_level';
    }
}
