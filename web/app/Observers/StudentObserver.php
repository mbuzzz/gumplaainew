<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Student;

class StudentObserver
{
    public function created(Student $student): void
    {
        AuditLog::record('siswa', 'Student', $student->id, 'created', null, $student->toArray());
    }

    public function updated(Student $student): void
    {
        $dirty = array_keys($student->getDirty());
        if (empty($dirty)) return;

        AuditLog::record(
            'siswa',
            'Student',
            $student->id,
            'updated',
            $student->getOriginal(),
            $student->getDirty()
        );
    }

    public function deleted(Student $student): void
    {
        AuditLog::record('siswa', 'Student', $student->id, 'deleted', $student->toArray(), null);
    }
}
