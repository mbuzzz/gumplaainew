<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();

            // Null for final grades, set for component scores
            $table->foreignId('assessment_component_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('formula_id')->nullable()
                ->references('id')->on('assessment_formulas')->nullOnDelete();

            // 'component' = raw score per PH/PTS/PAS
            // 'final'     = calculated final score from formula
            $table->string('grade_type', 20)->default('component');

            $table->decimal('score', 5, 2)->nullable();         // 0-100
            $table->string('letter_grade', 5)->nullable();      // A/B/C/D/E
            $table->string('predikat', 30)->nullable();         // Sangat Baik / Baik / ...

            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('calculated_at')->nullable();     // only for final
            $table->timestamps();

            // Unique constraint: one component score per student per subject per semester
            $table->unique(
                ['student_id', 'subject_id', 'semester_id', 'classroom_id', 'assessment_component_id', 'grade_type'],
                'grade_unique'
            );

            $table->index(['classroom_id', 'semester_id', 'grade_type']);
            $table->index(['student_id', 'semester_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};
