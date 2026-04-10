<?php

namespace App\Services\Scheduling;

use App\Models\LessonSchedule;
use App\Models\SchedulingConfig;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SchedulingService
{
    /**
     * Get or resolve the active SchedulingConfig for the builder.
     * Falls back to the latest config if no active one is found.
     */
    public function resolveActiveConfig(): SchedulingConfig
    {
        return SchedulingConfig::where('status', 'aktif')->latest()->firstOr(
            fn () => SchedulingConfig::latest()->firstOrFail()
        );
    }

    /**
     * Add a subject to the schedule board for a classroom on a given day.
     *
     * @throws \RuntimeException if the subject is already scheduled on this day for this class
     */
    public function addLesson(
        int $classroomId,
        int $subjectId,
        string $dayName,
        SchedulingConfig $config,
        string $color = 'gray'
    ): LessonSchedule {
        // Check for duplicate on same day
        $exists = LessonSchedule::where('classroom_id', $classroomId)
            ->where('subject_id', $subjectId)
            ->where('day_name', $dayName)
            ->where('scheduling_config_id', $config->id)
            ->exists();

        if ($exists) {
            throw new \RuntimeException('Mata pelajaran ini sudah ada di hari yang sama untuk kelas ini.');
        }

        $lastOrder = LessonSchedule::where('classroom_id', $classroomId)
            ->where('day_name', $dayName)
            ->max('sort_order') ?? 0;

        return LessonSchedule::create([
            'scheduling_config_id' => $config->id,
            'classroom_id' => $classroomId,
            'subject_id' => $subjectId,
            'day_name' => $dayName,
            'sort_order' => $lastOrder + 1,
            'color' => $color,
        ]);
    }

    /**
     * Assign a teacher to a schedule slot.
     * Checks for time conflicts if a time_slot_id is set.
     *
     * @throws \RuntimeException on conflict
     */
    public function assignTeacher(LessonSchedule $schedule, User $teacher): LessonSchedule
    {
        if ($schedule->time_slot_id && $this->hasConflict($teacher, $schedule->day_name, $schedule->time_slot_id, $schedule->id)) {
            throw new \RuntimeException(
                "Guru {$teacher->name} sudah mengajar di jam yang sama pada hari {$schedule->day_name}."
            );
        }

        $schedule->update(['teacher_id' => $teacher->id]);

        return $schedule->fresh();
    }

    /**
     * Reorder lessons within/across columns (drag & drop).
     */
    public function reorder(string $dayName, array $orderedIds): void
    {
        DB::transaction(function () use ($dayName, $orderedIds) {
            foreach ($orderedIds as $index => $id) {
                LessonSchedule::where('id', $id)->update([
                    'day_name' => $dayName,
                    'sort_order' => $index,
                ]);
            }
        });
    }

    /**
     * Remove a lesson from the schedule.
     */
    public function removeLesson(int $scheduleId): void
    {
        LessonSchedule::findOrFail($scheduleId)->delete();
    }

    /**
     * Check if a teacher has a scheduling conflict.
     *
     * @param User $teacher
     * @param string $dayName
     * @param int $timeSlotId
     * @param int|null $excludeScheduleId  Used when updating (exclude self)
     */
    public function hasConflict(User $teacher, string $dayName, int $timeSlotId, ?int $excludeScheduleId = null): bool
    {
        return LessonSchedule::where('teacher_id', $teacher->id)
            ->where('day_name', $dayName)
            ->where('time_slot_id', $timeSlotId)
            ->when($excludeScheduleId, fn ($q) => $q->where('id', '!=', $excludeScheduleId))
            ->exists();
    }

    /**
     * Get random color for new lesson card.
     */
    public function randomColor(): string
    {
        $colors = ['gray', 'blue', 'green', 'yellow', 'red', 'purple', 'indigo', 'pink', 'orange'];
        return $colors[array_rand($colors)];
    }
}
