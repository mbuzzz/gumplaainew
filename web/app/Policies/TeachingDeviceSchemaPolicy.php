<?php

namespace App\Policies;

class TeachingDeviceSchemaPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'teaching_device_schema';
    }
}
