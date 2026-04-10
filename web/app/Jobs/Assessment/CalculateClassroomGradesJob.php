<?php

namespace App\Jobs\Assessment;

use App\Models\Classroom;
use App\Models\Semester;
use App\Models\Subject;
use App\Services\Assessment\AssessmentCalculationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

/**
 * Background job to calculate final grades for all students
 * in a classroom for a given semester and subject.
 * Dispatched when Waka Kurikulum/Teacher clicks "Hitung Final" in the UI.
 */
class CalculateClassroomGradesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 300;

    public function __construct(
        public readonly int $classroomId,
        public readonly int $semesterId,
        public readonly int $subjectId,
        public readonly int $triggeredBy,
    ) {}

    public function handle(AssessmentCalculationService $service): void
    {
        Log::info("CalculateClassroomGradesJob started", [
            'classroom_id' => $this->classroomId,
            'semester_id'  => $this->semesterId,
            'subject_id'   => $this->subjectId,
        ]);

        $result = $service->calculateForClassroom(
            $this->classroomId,
            $this->semesterId,
            $this->subjectId
        );

        Log::info("CalculateClassroomGradesJob completed", $result);

        if (!empty($result['errors'])) {
            Log::warning("Grade calculation had errors", ['errors' => $result['errors']]);
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::error('CalculateClassroomGradesJob failed: ' . $e->getMessage(), [
            'classroom_id' => $this->classroomId,
        ]);
    }
}
