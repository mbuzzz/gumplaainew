<?php

namespace Tests\Unit\Services;

use App\Enums\StudentStatus;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\StudentClassroom;
use App\Services\School\GradePromotionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class GradePromotionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected GradePromotionService $service;
    protected AcademicYear $sourceYear;
    protected AcademicYear $targetYear;
    protected Classroom $sourceClassroom;
    protected Classroom $targetClassroom;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GradePromotionService();

        $this->sourceYear = AcademicYear::factory()->create(['name' => '2024/2025']);
        $this->targetYear = AcademicYear::factory()->create(['name' => '2025/2026']);
        $this->sourceClassroom = Classroom::factory()->create([
            'academic_year_id' => $this->sourceYear->id,
            'name' => 'VII-A',
            'is_active' => true,
        ]);
        $this->targetClassroom = Classroom::factory()->create([
            'academic_year_id' => $this->targetYear->id,
            'name' => 'VIII-A',
            'is_active' => true,
        ]);
    }

    private function createStudentInClassroom(): Student
    {
        $student = Student::factory()->create(['status' => StudentStatus::Aktif]);
        StudentClassroom::factory()->create([
            'student_id' => $student->id,
            'classroom_id' => $this->sourceClassroom->id,
            'academic_year_id' => $this->sourceYear->id,
            'status' => 'aktif',
        ]);
        return $student;
    }

    /** @test */
    public function it_throws_on_invalid_action(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->service->process([], 'tidak_valid', $this->sourceClassroom->id, $this->targetYear->id);
    }

    /** @test */
    public function it_throws_when_naik_missing_target_classroom(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->service->process([1], 'naik', $this->sourceClassroom->id, $this->targetYear->id, null);
    }

    /** @test */
    public function it_promotes_student_to_new_classroom(): void
    {
        $student = $this->createStudentInClassroom();

        $count = $this->service->process(
            [$student->id],
            'naik',
            $this->sourceClassroom->id,
            $this->targetYear->id,
            $this->targetClassroom->id
        );

        $this->assertEquals(1, $count);

        // Old placement should be closed
        $this->assertDatabaseHas('student_classrooms', [
            'student_id' => $student->id,
            'classroom_id' => $this->sourceClassroom->id,
            'status' => 'naik',
        ]);

        // New placement should be active
        $this->assertDatabaseHas('student_classrooms', [
            'student_id' => $student->id,
            'classroom_id' => $this->targetClassroom->id,
            'status' => 'aktif',
        ]);
    }

    /** @test */
    public function it_graduates_student(): void
    {
        $student = $this->createStudentInClassroom();

        $this->service->process(
            [$student->id],
            'lulus',
            $this->sourceClassroom->id,
            $this->targetYear->id
        );

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'status' => StudentStatus::Alumni->value,
        ]);
    }

    /** @test */
    public function it_transfers_out_student(): void
    {
        $student = $this->createStudentInClassroom();

        $this->service->process(
            [$student->id],
            'mutasi',
            $this->sourceClassroom->id,
            $this->targetYear->id
        );

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'status' => StudentStatus::MutasiKeluar->value,
        ]);
    }
}
