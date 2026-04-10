<?php

namespace App\Services\AI;

use App\Models\AssessmentComponent;
use App\Models\AcademicYear;
use App\Models\CurriculumRule;
use App\Models\CurriculumVersion;
use App\Models\LessonSchedule;
use App\Models\ReportTemplate;
use App\Models\SchoolProfile;
use App\Models\Semester;
use App\Models\Student;
use App\Models\SystemSetting;
use App\Models\TeachingDeviceField;
use App\Models\TeachingDeviceSchema;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

/**
 * Builds a rich, school-specific system prompt for the AI assistant.
 * Includes: school profile, active curriculum, assessment components,
 * dynamic rules, teaching device schema, and report description format.
 */
class AIContextBuilder
{
    const CACHE_TTL = 600; // 10 minutes
    const CACHE_KEY = 'ai.system_context';

    public function build(?User $user = null): string
    {
        $base = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn () => $this->buildBaseContext());
        $userContext = $user ? $this->buildUserContext($user) : '';
        $custom = SystemSetting::where('key', 'ai_system_prompt_extra')->value('value') ?? '';

        return implode("\n\n", array_filter([$base, $userContext, $custom]));
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    // ── Private Builders ───────────────────────────────────────────

    private function buildBaseContext(): string
    {
        $profile          = SchoolProfile::first();
        $activeYear       = AcademicYear::where('is_active', true)->first();
        $activeSemester   = Semester::where('is_active', true)->first();
        $activeCurriculum = CurriculumVersion::where('status', 'published')
            ->latest('published_at')->first();

        $components = $this->buildAssessmentContext($activeCurriculum);
        $rules      = $this->buildRulesContext($activeCurriculum);
        $tdContext  = $this->buildTeachingDeviceContext($activeCurriculum);
        $rdContext  = $this->buildReportDescriptionContext($activeCurriculum);
        $studentCount = Student::where('status', 'aktif')->count();

        return <<<PROMPT
        Kamu adalah Asisten Kurikulum AI untuk {$this->val($profile?->name, 'sekolah ini')}.

        ## Identitas Sekolah
        - Nama: {$this->val($profile?->name)}
        - NPSN: {$this->val($profile?->npsn)}
        - Kepala Sekolah: {$this->val($profile?->principal_name)}
        - Waka Kurikulum: {$this->val($profile?->curriculum_coordinator_name)}

        ## Periode Aktif
        - Tahun Ajaran: {$this->val($activeYear?->name, 'Belum ditentukan')}
        - Semester: {$this->val($activeSemester?->name, 'Belum ditentukan')}

        ## Kurikulum Aktif
        - Nama: {$this->val($activeCurriculum?->name, 'Belum ada kurikulum aktif')}
        - Versi: {$this->val($activeCurriculum?->version_number)}

        ## Komponen Penilaian
        {$components}

        ## Aturan Kurikulum
        {$rules}

        {$tdContext}

        {$rdContext}

        ## Data Sistem
        - Jumlah siswa aktif: {$studentCount}

        ## Panduan Respons
        - Jawab selalu dalam Bahasa Indonesia yang formal namun mudah dipahami.
        - Gunakan data di atas sebagai rujukan utama sebelum memberikan saran umum.
        - Untuk tugas **pembuatan perangkat ajar**: ikuti field schema yang tercantum di atas, hasilkan sesuai struktur field yang diminta.
        - Untuk tugas **deskripsi raport**: ikuti format template deskripsi yang tercantum di atas persis, isi variabel yang tersedia.
        - Jika tidak ada schema/format yang terdefinisi, beri tahu pengguna agar Waka Kurikulum mendefinisikannya terlebih dahulu.
        - Jangan menampilkan atau menyarankan informasi yang bisa melanggar privasi siswa.
        PROMPT;
    }

    private function buildAssessmentContext(?CurriculumVersion $cv): string
    {
        if (!$cv) return 'Belum ada komponen penilaian aktif.';

        return AssessmentComponent::where('curriculum_version_id', $cv->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($c) => "- {$c->name} ({$c->code}): bobot {$c->weight}%")
            ->join("\n") ?: 'Tidak ada komponen penilaian.';
    }

    private function buildRulesContext(?CurriculumVersion $cv): string
    {
        if (!$cv) return '';

        return CurriculumRule::whereHas('group', fn ($q) =>
            $q->where('curriculum_version_id', $cv->id))
            ->with('group')
            ->limit(30)
            ->get()
            ->map(fn ($r) => "- [{$r->group->name}] {$r->rule_key}: {$r->rule_value}")
            ->join("\n");
    }

    /**
     * Inject teaching device schema fields so AI knows the structure to fill.
     * "Schema aktif" = published schema linked to active curriculum.
     */
    private function buildTeachingDeviceContext(?CurriculumVersion $cv): string
    {
        $schemas = TeachingDeviceSchema::where('status', 'published')
            ->when($cv, fn ($q) => $q->where('curriculum_version_id', $cv->id))
            ->with(['fields' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->get();

        if ($schemas->isEmpty()) return '';

        $lines = ["## Schema Perangkat Ajar (Digunakan untuk Generate Konten Perangkat Mengajar)"];
        foreach ($schemas as $schema) {
            $lines[] = "\n### Schema: {$schema->name}";
            foreach ($schema->fields as $field) {
                $required = $field->is_required ? ' [WAJIB]' : '';
                $lines[] = "- **{$field->label}** (`{$field->field_key}`, tipe: {$field->field_type}){$required}"
                    . ($field->description ? " — {$field->description}" : '');
            }
        }
        $lines[] = "\n> Saat diminta generate perangkat ajar, hasilkan konten untuk SETIAP field di atas.";

        return implode("\n", $lines);
    }

    /**
     * Inject report description format templates so AI generates
     * descriptions that match the dynamic format set by Waka Kurikulum.
     */
    private function buildReportDescriptionContext(?CurriculumVersion $cv): string
    {
        // Look for description format setting in curriculum rules
        $descFormats = CurriculumRule::whereHas('group', fn ($q) =>
            $q->where('curriculum_version_id', $cv?->id)
              ->where('name', 'LIKE', '%deskripsi%'))
            ->with('group')
            ->get();

        // Also check report templates with description type sections
        $reportTemplates = ReportTemplate::where('status', 'published')
            ->when($cv, fn ($q) => $q->where('curriculum_version_id', $cv->id))
            ->with(['sections' => fn ($q) => $q->where('section_type', 'description')->where('is_active', true)])
            ->get()
            ->filter(fn ($t) => $t->sections->isNotEmpty());

        if ($descFormats->isEmpty() && $reportTemplates->isEmpty()) return '';

        $lines = ["## Format Deskripsi Raport (Digunakan untuk Generate Deskripsi Siswa)"];

        foreach ($descFormats as $rule) {
            $lines[] = "- {$rule->rule_key}: {$rule->rule_value}";
        }

        foreach ($reportTemplates as $template) {
            $lines[] = "\n### Template: {$template->name}";
            foreach ($template->sections as $section) {
                $config = $section->config_json ?? [];
                if (!empty($config['description_format'])) {
                    $lines[] = "Format: {$config['description_format']}";
                }
                if (!empty($config['available_variables'])) {
                    $vars = implode(', ', $config['available_variables']);
                    $lines[] = "Variabel tersedia: {$vars}";
                }
            }
        }

        $lines[] = "\n> Saat diminta generate deskripsi raport, ikuti format di atas. Isi variabel dengan data siswa yang relevan.";

        return implode("\n", $lines);
    }

    private function buildUserContext(User $user): string
    {
        $roleNames = $user->roles->pluck('name')->join(', ');
        $context   = "## Konteks Pengguna Saat Ini\n- Nama: {$user->name}\n- Role: {$roleNames}";

        if ($user->homeroomClassrooms->isNotEmpty()) {
            $classroom    = $user->homeroomClassrooms->first();
            $studentCount = $classroom->students()->where('status', 'aktif')->count();
            $context .= "\n- Wali Kelas: {$classroom->name} ({$studentCount} siswa aktif)";
        }

        return $context;
    }

    private function val(mixed $value, string $fallback = '-'): string
    {
        return $value ? (string) $value : $fallback;
    }
}

