<?php

namespace App\Filament\Pages;

use App\Enums\StudentStatus;
use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\StudentClassroom;
use App\Services\School\StudentTransferService;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Log;
use UnitEnum;

class StudentTransferPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;
    protected static string|UnitEnum|null $navigationGroup = 'Kesiswaan';
    protected static ?string $navigationLabel = 'Mutasi Siswa';
    protected static ?string $title = 'Mutasi Siswa';
    protected static ?int $navigationSort = 3;
    protected string $view = 'filament.pages.student-transfer';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyPermission(['manage_student_transfer', 'view_any_student']) ||
               auth()->user()->hasRole('Super Admin');
    }

    public ?string $transfer_type = 'masuk';
    public ?string $student_id = null;
    public ?string $classroom_id = null;
    public ?string $reason = null;
    // Mutasi masuk fields
    public ?string $nis = null;
    public ?string $name = null;
    public ?string $gender = 'laki_laki';
    public ?string $birth_place = null;
    public ?string $birth_date = null;
    public ?string $previous_school = null;

    public function form(Schema $form): Schema
    {
        return $form->schema([
            Section::make('Tipe Mutasi')->schema([
                Select::make('transfer_type')->label('Tipe Mutasi')
                    ->options(['masuk' => 'Mutasi Masuk', 'keluar' => 'Mutasi Keluar'])
                    ->default('masuk')->reactive()->required(),
            ]),

            // Mutasi Keluar
            Section::make('Data Siswa Keluar')
                ->visible(fn () => $this->transfer_type === 'keluar')
                ->schema([
                    Select::make('student_id')->label('Pilih Siswa')
                        ->options(Student::where('status', 'aktif')->pluck('name', 'id'))
                        ->searchable()->required(),
                    Textarea::make('reason')->label('Alasan Mutasi')->rows(2)->required(),
                ]),

            // Mutasi Masuk
            Section::make('Data Siswa Masuk')
                ->visible(fn () => $this->transfer_type === 'masuk')
                ->schema([
                    TextInput::make('nis')->label('NIS')->required(),
                    TextInput::make('name')->label('Nama Lengkap')->required(),
                    Select::make('gender')->label('Jenis Kelamin')
                        ->options(['laki_laki' => 'Laki-laki', 'perempuan' => 'Perempuan'])->required(),
                    TextInput::make('birth_place')->label('Tempat Lahir'),
                    DatePicker::make('birth_date')->label('Tanggal Lahir'),
                    TextInput::make('previous_school')->label('Asal Sekolah'),
                    Select::make('classroom_id')->label('Kelas Tujuan')
                        ->options(Classroom::where('is_active', true)->pluck('name', 'id'))
                        ->searchable()->required(),
                    Textarea::make('reason')->label('Keterangan')->rows(2),
                ])->columns(2),
        ]);
    }

    public function processTransfer(): void
    {
        $service = app(StudentTransferService::class);

        try {
            if ($this->transfer_type === 'keluar') {
                if (!$this->student_id) {
                    Notification::make()->title('Pilih siswa')->warning()->send();
                    return;
                }

                $student = Student::findOrFail($this->student_id);
                $service->transferOut($student, $this->reason);

                Notification::make()
                    ->title("Siswa {$student->name} berhasil dimutasikan keluar")
                    ->success()->send();

            } elseif ($this->transfer_type === 'masuk') {
                if (!$this->nis || !$this->name || !$this->classroom_id) {
                    Notification::make()->title('Lengkapi data siswa')->warning()->send();
                    return;
                }

                $student = $service->transferIn(
                    ['nis' => $this->nis, 'name' => $this->name, 'gender' => $this->gender,
                     'birth_place' => $this->birth_place, 'birth_date' => $this->birth_date],
                    $this->classroom_id,
                    $this->previous_school,
                    $this->reason
                );

                Notification::make()
                    ->title("Siswa {$student->name} berhasil ditambahkan (mutasi masuk)")
                    ->success()->send();
            }

            $this->reset(['student_id', 'classroom_id', 'reason', 'nis', 'name', 'gender', 'birth_place', 'birth_date', 'previous_school']);

        } catch (\Throwable $e) {
            Log::error('StudentTransfer error: ' . $e->getMessage());
            Notification::make()->title('Terjadi kesalahan: ' . $e->getMessage())->danger()->send();
        }
    }
}
