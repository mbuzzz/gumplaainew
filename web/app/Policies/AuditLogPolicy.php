<?php

namespace App\Policies;

class AuditLogPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'audit_log';
    }
}
