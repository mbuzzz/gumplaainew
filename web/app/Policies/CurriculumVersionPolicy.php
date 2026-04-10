<?php

namespace App\Policies;

class CurriculumVersionPolicy extends BasePolicy
{
    protected function permissionPrefix(): string
    {
        return 'curriculum_version';
    }
}
