<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Classroom;

class ClassroomObserver
{
    public function created(Classroom $classroom): void
    {
        AuditLog::record('kelas', 'Classroom', $classroom->id, 'created', null, $classroom->toArray());
    }

    public function updated(Classroom $classroom): void
    {
        $dirty = $classroom->getDirty();
        if (empty($dirty)) return;

        AuditLog::record('kelas', 'Classroom', $classroom->id, 'updated',
            array_intersect_key($classroom->getOriginal(), $dirty),
            $dirty
        );
    }

    public function deleted(Classroom $classroom): void
    {
        AuditLog::record('kelas', 'Classroom', $classroom->id, 'deleted', $classroom->toArray(), null);
    }
}
