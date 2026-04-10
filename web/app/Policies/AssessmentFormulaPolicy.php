<?php

namespace App\Policies;

class AssessmentFormulaPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'assessment_formula';
    }
}
