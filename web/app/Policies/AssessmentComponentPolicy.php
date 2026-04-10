<?php

namespace App\Policies;

class AssessmentComponentPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'assessment_component';
    }
}
