<?php

namespace App\Filament\Pages;

use App\Enums\StudentStatus;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Student;
use App\Services\School\GradePromotionService;
use BackedEnum;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Log;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class GradePromotionPage extends Page implements HasForms, HasTable
{
    use InteractsWithForms, InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUp;
    protected static string|UnitEnum|null $navigationGroup = 'Kesiswaan';
    protected static ?string $navigationLabel = 'Kenaikan Kelas';
    protected static ?string $title = 'Kenaikan Kelas';
    protected static ?int $navigationSort = 2;
    protected string $view = 'filament.pages.grade-promotion';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyPermission(['manage_grade_promotion', 'view_any_student']) ||
               auth()->user()->hasRole('Super Admin');
    }

    public ?string $source_academic_year_id = null;
    public ?string $target_academic_year_id = null;
    public ?string $source_classroom_id = null;
    public ?string $target_classroom_id = null;
    public array $selectedStudents = [];
    public string $action = 'naik'; // naik, tinggal, lulus, mutasi

    public function table(Table $table): Table
    {
        return $table
            ->query(function (): Builder {
                if (!$this->source_classroom_id) {
                    return Student::query()->whereRaw('1 = 0');
                }
                return Student::query()
                    ->whereHas('classrooms', function ($q) {
                        $q->where('classroom_id', $this->source_classroom_id)
                          ->where('status', 'aktif');
                    })
                    ->where('status', 'aktif');
            })
            ->columns([
                TextColumn::make('nis')->label('NIS')->searchable(),
                TextColumn::make('name')->label('Nama')->searchable()->sortable()->weight('bold'),
                TextColumn::make('gender')->label('JK')->badge()
                    ->formatStateUsing(fn ($state) => $state?->label() ?? '-'),
            ])
            ->checkboxesPosition('before')
            ->recordCheckboxPosition('before');
    }

    public function processPromotion(): void
    {
        if (empty($this->selectedStudents)) {
            Notification::make()->title('Pilih siswa terlebih dahulu')->warning()->send();
            return;
        }

        if (!$this->target_academic_year_id) {
            Notification::make()->title('Pilih tahun ajaran tujuan')->warning()->send();
            return;
        }

        try {
            $service = app(GradePromotionService::class);
            $count = $service->process(
                $this->selectedStudents,
                $this->action,
                $this->source_classroom_id,
                $this->target_academic_year_id,
                $this->target_classroom_id
            );

            Notification::make()
                ->title("Berhasil memproses {$count} siswa")
                ->success()
                ->send();

            $this->selectedStudents = [];
        } catch (\InvalidArgumentException $e) {
            Notification::make()->title($e->getMessage())->warning()->send();
        } catch (\Throwable $e) {
            Log::error('GradePromotion error: ' . $e->getMessage());
            Notification::make()->title('Terjadi kesalahan sistem.')->danger()->send();
        }
    }

    protected function getFormSchema(): array
    {
        return [
            Select::make('source_academic_year_id')->label('Tahun Ajaran Asal')
                ->options(AcademicYear::pluck('name', 'id'))->reactive()->required(),
            Select::make('source_classroom_id')->label('Kelas Asal')
                ->options(function () {
                    if (!$this->source_academic_year_id) return [];
                    return Classroom::where('academic_year_id', $this->source_academic_year_id)
                        ->pluck('name', 'id');
                })->reactive()->required(),
            Select::make('target_academic_year_id')->label('Tahun Ajaran Tujuan')
                ->options(AcademicYear::pluck('name', 'id'))->reactive()->required(),
            Select::make('target_classroom_id')->label('Kelas Tujuan')
                ->options(function () {
                    if (!$this->target_academic_year_id) return [];
                    return Classroom::where('academic_year_id', $this->target_academic_year_id)
                        ->pluck('name', 'id');
                })->nullable(),
            Select::make('action')->label('Aksi')
                ->options([
                    'naik' => 'Naik Kelas',
                    'tinggal' => 'Tinggal Kelas',
                    'lulus' => 'Lulus',
                    'mutasi' => 'Mutasi Keluar',
                ])->default('naik')->required(),
        ];
    }
}
