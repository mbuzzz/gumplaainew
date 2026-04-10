<?php

namespace App\Policies;

class ReportTemplatePolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'report_template';
    }
}
