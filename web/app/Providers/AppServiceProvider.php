<?php

namespace App\Providers;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Semester;
use App\Models\Student;
use App\Models\SystemSetting;
use App\Models\User;
use App\Observers\ClassroomObserver;
use App\Observers\StudentObserver;
use App\Observers\SystemSettingObserver;
use App\Observers\UserObserver;
use App\Services\AI\AIAssistantService;
use App\Services\AI\AIContextBuilder;
use App\Services\AI\AIFeatureContextBuilder;
use App\Services\Assessment\AssessmentCalculationService;
use App\Services\Assessment\AttendanceService;
use App\Services\Assessment\FormulaPreviewService;
use App\Services\Curriculum\CurriculumCloneService;
use App\Services\Curriculum\CurriculumPublishService;
use App\Services\Report\ReportDataService;
use App\Services\School\GradePromotionService;
use App\Services\School\StudentTransferService;
use App\Services\Scheduling\SchedulingService;
use App\Repositories\Assessment\AttendanceRepository;
use App\Repositories\Assessment\GradeRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(GradePromotionService::class);
        $this->app->singleton(StudentTransferService::class);
        $this->app->singleton(SchedulingService::class);
        $this->app->singleton(AIContextBuilder::class);
        $this->app->singleton(AIAssistantService::class);
        $this->app->singleton(AIFeatureContextBuilder::class);
        $this->app->singleton(CurriculumCloneService::class);
        $this->app->singleton(CurriculumPublishService::class);
        $this->app->singleton(FormulaPreviewService::class);
        $this->app->singleton(AttendanceService::class);
        $this->app->singleton(AssessmentCalculationService::class);
        $this->app->singleton(GradeRepository::class);
        $this->app->singleton(AttendanceRepository::class);
        $this->app->singleton(ReportDataService::class);
    }

    public function boot(): void
    {
        // Register model observers for automatic audit logging & side effects
        Student::observe(StudentObserver::class);
        User::observe(UserObserver::class);
        Classroom::observe(ClassroomObserver::class);
        SystemSetting::observe(SystemSettingObserver::class);

        // Also clear AI context cache when settings change (AI uses school/curriculum context)
        SystemSetting::updated(function () {
            AIContextBuilder::clearCache();
        });

        // Single Active Enforcement — only one AcademicYear can be active at a time
        AcademicYear::saving(function (AcademicYear $year) {
            if ($year->is_active && $year->isDirty('is_active')) {
                AcademicYear::where('id', '!=', $year->id)->update(['is_active' => false]);
            }
        });

        // Single Active Enforcement — only one Semester can be active at a time
        Semester::saving(function (Semester $semester) {
            if ($semester->is_active && $semester->isDirty('is_active')) {
                Semester::where('id', '!=', $semester->id)->update(['is_active' => false]);
            }
        });
    }
}
