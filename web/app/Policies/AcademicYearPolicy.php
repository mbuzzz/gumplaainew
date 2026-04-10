<?php

namespace App\Policies;

class AcademicYearPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'academic_year';
    }
}
