<?php

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\CurriculumVersion;
use App\Models\SchedulingConfig;
use App\Models\SchedulingConstraint;
use App\Models\SchedulingTimeSlot;
use Illuminate\Database\Seeder;

class DefaultSchedulingConfigSeeder extends Seeder
{
    /**
     * Seed default scheduling configuration with time slots and constraints.
     */
    public function run(): void
    {
        $curriculum = CurriculumVersion::where('code', 'KUR-MERDEKA-01')->first();

        if (!$curriculum) {
            $this->command->warn('Default curriculum not found. Run DefaultCurriculumSeeder first.');

            return;
        }

        // Create scheduling config
        $config = SchedulingConfig::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Konfigurasi Jadwal Standar',
            'description' => 'Konfigurasi jadwal standar sekolah dengan 6 hari aktif',
            'school_days_json' => ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'],
            'status' => PublishStatus::Published,
            'version_number' => 1,
            'published_at' => now(),
            'published_by' => 1,
        ]);

        // Create time slots for each day
        $this->createTimeSlots($config);

        // Create constraints
        $this->createConstraints($config);
    }

    private function createTimeSlots(SchedulingConfig $config): void
    {
        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

        // Standard session times
        $sessions = [
            ['session' => 1, 'start' => '07:00', 'end' => '07:45', 'is_break' => false],
            ['session' => 2, 'start' => '07:45', 'end' => '08:30', 'is_break' => false],
            // Istirahat 1
            ['session' => 0, 'start' => '08:30', 'end' => '08:45', 'is_break' => true, 'name' => 'Istirahat 1'],
            ['session' => 3, 'start' => '08:45', 'end' => '09:30', 'is_break' => false],
            ['session' => 4, 'start' => '09:30', 'end' => '10:15', 'is_break' => false],
            // Istirahat 2
            ['session' => 0, 'start' => '10:15', 'end' => '10:30', 'is_break' => true, 'name' => 'Istirahat 2'],
            ['session' => 5, 'start' => '10:30', 'end' => '11:15', 'is_break' => false],
            ['session' => 6, 'start' => '11:15', 'end' => '12:00', 'is_break' => false],
            // Istirahat 3 (Sholat Dzuhur)
            ['session' => 0, 'start' => '12:00', 'end' => '12:30', 'is_break' => true, 'name' => 'Sholat Dzuhur'],
            ['session' => 7, 'start' => '12:30', 'end' => '13:15', 'is_break' => false],
            ['session' => 8, 'start' => '13:15', 'end' => '14:00', 'is_break' => false],
            // Istirahat 4
            ['session' => 0, 'start' => '14:00', 'end' => '14:15', 'is_break' => true, 'name' => 'Istirahat Sore'],
            ['session' => 9, 'start' => '14:15', 'end' => '15:00', 'is_break' => false],
            ['session' => 10, 'start' => '15:00', 'end' => '15:45', 'is_break' => false],
        ];

        // Friday special schedule (shorter for Jumat prayer)
        $fridaySessions = [
            ['session' => 1, 'start' => '07:00', 'end' => '07:40', 'is_break' => false],
            ['session' => 2, 'start' => '07:40', 'end' => '08:20', 'is_break' => false],
            ['session' => 3, 'start' => '08:20', 'end' => '09:00', 'is_break' => false],
            ['session' => 4, 'start' => '09:00', 'end' => '09:40', 'is_break' => false],
            ['session' => 5, 'start' => '09:40', 'end' => '10:20', 'is_break' => false],
            ['session' => 6, 'start' => '10:20', 'end' => '11:00', 'is_break' => false],
            // Persiapan Sholat Jumat
            ['session' => 0, 'start' => '11:00', 'end' => '12:00', 'is_break' => true, 'name' => 'Sholat Jumat'],
        ];

        // Saturday special schedule (half day)
        $saturdaySessions = [
            ['session' => 1, 'start' => '07:00', 'end' => '07:45', 'is_break' => false],
            ['session' => 2, 'start' => '07:45', 'end' => '08:30', 'is_break' => false],
            ['session' => 0, 'start' => '08:30', 'end' => '08:45', 'is_break' => true, 'name' => 'Istirahat'],
            ['session' => 3, 'start' => '08:45', 'end' => '09:30', 'is_break' => false],
            ['session' => 4, 'start' => '09:30', 'end' => '10:15', 'is_break' => false],
            ['session' => 5, 'start' => '10:15', 'end' => '11:00', 'is_break' => false],
            ['session' => 6, 'start' => '11:00', 'end' => '11:45', 'is_break' => false],
        ];

        $sortOrder = 1;

        foreach ($days as $day) {
            $daySessions = $sessions;

            if ($day === 'jumat') {
                $daySessions = $fridaySessions;
            } elseif ($day === 'sabtu') {
                $daySessions = $saturdaySessions;
            }

            foreach ($daySessions as $session) {
                $sessionName = $session['is_break']
                    ? ($session['name'] ?? 'Istirahat')
                    : "Sesi {$session['session']}";

                SchedulingTimeSlot::create([
                    'scheduling_config_id' => $config->id,
                    'day_name' => $day,
                    'session_name' => $sessionName,
                    'start_time' => $session['start'],
                    'end_time' => $session['end'],
                    'sort_order' => $sortOrder++,
                    'is_break' => $session['is_break'],
                    'is_active' => true,
                ]);
            }
        }
    }

    private function createConstraints(SchedulingConfig $config): void
    {
        $constraints = [
            [
                'constraint_key' => 'max_subject_per_day',
                'constraint_name' => 'Maksimal Mata Pelajaran per Hari',
                'constraint_type' => 'limit',
                'constraint_value_json' => ['value' => 6],
                'description' => 'Batas maksimal jumlah mata pelajaran berbeda dalam satu hari',
            ],
            [
                'constraint_key' => 'min_sessions_per_subject',
                'constraint_name' => 'Minimal Sesi per Mata Pelajaran per Minggu',
                'constraint_type' => 'limit',
                'constraint_value_json' => ['value' => 2],
                'description' => 'Batas minimal sesi untuk setiap mata pelajaran dalam seminggu',
            ],
            [
                'constraint_key' => 'max_double_sessions',
                'constraint_name' => 'Maksimal Sesi Ganda Berturut-turut',
                'constraint_type' => 'limit',
                'constraint_value_json' => ['value' => 2],
                'description' => 'Batas maksimal sesi ganda (2 jam pelajaran berturut-turut) untuk satu mata pelajaran',
            ],
            [
                'constraint_key' => 'lunch_break_required',
                'constraint_name' => 'Wajib Ada Istirahat Siang',
                'constraint_type' => 'boolean',
                'constraint_value_json' => ['value' => true],
                'description' => 'Harus ada jeda istirahat siang minimal 30 menit',
            ],
            [
                'constraint_key' => 'prayer_time_buffer',
                'constraint_name' => 'Buffer Waktu Sholat',
                'constraint_type' => 'time',
                'constraint_value_json' => [
                    'dzuhur' => ['before' => 10, 'after' => 15],
                    'ashar' => ['before' => 10, 'after' => 15],
                ],
                'description' => 'Waktu buffer sebelum dan sesudah waktu sholat',
            ],
            [
                'constraint_key' => 'teacher_max_sessions_per_day',
                'constraint_name' => 'Maksimal Sesi Guru per Hari',
                'constraint_type' => 'limit',
                'constraint_value_json' => ['value' => 8],
                'description' => 'Batas maksimal sesi mengajar untuk satu guru dalam sehari',
            ],
            [
                'constraint_key' => 'homeroom_morning',
                'constraint_name' => 'Wali Kelas di Jam Pertama',
                'constraint_type' => 'preference',
                'constraint_value_json' => ['sessions' => [1, 2]],
                'description' => 'Preferensi wali kelas mengajar di jam pertama atau kedua',
            ],
            [
                'constraint_key' => 'avoid_last_session',
                'constraint_name' => 'Hindari Sesi Terakhir untuk Pelajaran Berat',
                'constraint_type' => 'preference',
                'constraint_value_json' => ['subjects' => ['matematika', 'fisika', 'kimia']],
                'description' => 'Mata pelajaran dengan beban kognitif tinggi sebaiknya tidak di sesi terakhir',
            ],
        ];

        foreach ($constraints as $constraint) {
            SchedulingConstraint::create(array_merge($constraint, [
                'scheduling_config_id' => $config->id,
                'is_active' => true,
            ]));
        }
    }
}
