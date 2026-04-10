<?php

namespace App\Repositories\Assessment;

use App\Models\Attendance;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Repository for all attendance reads.
 */
class AttendanceRepository
{
    /**
     * Get a classroom's attendance for a specific date.
     * Returns [student_id => status].
     */
    public function getByClassroomAndDate(int $classroomId, string $date): array
    {
        return Attendance::where('classroom_id', $classroomId)
            ->where('date', $date)
            ->pluck('status', 'student_id')
            ->toArray();
    }

    /**
     * Get monthly calendar data for a student.
     * Returns collection of [date, status] for display.
     */
    public function getStudentMonthlyCalendar(int $studentId, string $yearMonth): Collection
    {
        return Attendance::where('student_id', $studentId)
            ->where('date', 'LIKE', $yearMonth . '%')
            ->orderBy('date')
            ->get(['date', 'status', 'notes']);
    }

    /**
     * Get counts per status for a classroom in a semester.
     */
    public function getClassroomStats(int $classroomId, int $semesterId): Collection
    {
        return DB::table('attendances as a')
            ->join('students as s', 'a.student_id', '=', 's.id')
            ->where('a.classroom_id', $classroomId)
            ->where('a.semester_id', $semesterId)
            ->select('a.student_id', 's.name as student_name', 's.nis',
                DB::raw("SUM(CASE WHEN a.status='hadir' THEN 1 ELSE 0 END) as hadir"),
                DB::raw("SUM(CASE WHEN a.status='izin'  THEN 1 ELSE 0 END) as izin"),
                DB::raw("SUM(CASE WHEN a.status='sakit' THEN 1 ELSE 0 END) as sakit"),
                DB::raw("SUM(CASE WHEN a.status='alpha' THEN 1 ELSE 0 END) as alpha"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('a.student_id', 's.name', 's.nis')
            ->orderBy('s.name')
            ->get();
    }
}
