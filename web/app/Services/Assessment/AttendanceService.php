<?php

namespace App\Services\Assessment;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Record attendance for multiple students in one classroom on one date.
     *
     * @param  int    $classroomId
     * @param  string $date         YYYY-MM-DD
     * @param  int    $academicYearId
     * @param  int    $semesterId
     * @param  array  $records      [{student_id, status, notes?}]
     * @param  int    $recordedBy
     * @return int    Number of records saved
     */
    public function recordBulk(
        int $classroomId,
        string $date,
        int $academicYearId,
        int $semesterId,
        array $records,
        int $recordedBy
    ): int {
        $count = 0;

        DB::transaction(function () use (
            $classroomId, $date, $academicYearId, $semesterId, $records, $recordedBy, &$count
        ) {
            foreach ($records as $record) {
                Attendance::updateOrCreate(
                    [
                        'student_id'   => $record['student_id'],
                        'classroom_id' => $classroomId,
                        'date'         => $date,
                    ],
                    [
                        'academic_year_id' => $academicYearId,
                        'semester_id'      => $semesterId,
                        'status'           => $record['status'],
                        'notes'            => $record['notes'] ?? null,
                        'recorded_by'      => $recordedBy,
                    ]
                );
                $count++;
            }
        });

        return $count;
    }

    /**
     * Get attendance summary for a student in a semester.
     * Returns [hadir, izin, sakit, alpha, total, percentage].
     */
    public function getSummary(int $studentId, int $semesterId): array
    {
        $rows = Attendance::where('student_id', $studentId)
            ->where('semester_id', $semesterId)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $hadir = (int) ($rows[Attendance::STATUS_HADIR] ?? 0);
        $izin  = (int) ($rows[Attendance::STATUS_IZIN]  ?? 0);
        $sakit = (int) ($rows[Attendance::STATUS_SAKIT] ?? 0);
        $alpha = (int) ($rows[Attendance::STATUS_ALPHA] ?? 0);
        $total = $hadir + $izin + $sakit + $alpha;

        return [
            'hadir'      => $hadir,
            'izin'       => $izin,
            'sakit'      => $sakit,
            'alpha'      => $alpha,
            'total'      => $total,
            'percentage' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0,
        ];
    }

    /**
     * Get students with high absence count (alpha) in a classroom/semester.
     */
    public function getHighAbsentStudents(int $classroomId, int $semesterId, int $threshold = 5): array
    {
        return Attendance::where('classroom_id', $classroomId)
            ->where('semester_id', $semesterId)
            ->where('status', Attendance::STATUS_ALPHA)
            ->select('student_id', DB::raw('count(*) as alpha_count'))
            ->groupBy('student_id')
            ->having('alpha_count', '>=', $threshold)
            ->with('student:id,name,nis')
            ->get()
            ->map(fn ($row) => [
                'student'     => $row->student,
                'alpha_count' => $row->alpha_count,
            ])
            ->toArray();
    }
}
