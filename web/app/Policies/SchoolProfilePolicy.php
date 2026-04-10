<?php

namespace App\Policies;

class SchoolProfilePolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'school_profile';
    }
}
