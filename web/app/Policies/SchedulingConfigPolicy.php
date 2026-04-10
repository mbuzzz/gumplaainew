<?php

namespace App\Policies;

class SchedulingConfigPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'scheduling_config';
    }
}
