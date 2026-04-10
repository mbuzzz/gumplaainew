# Implementation Plan — Gumpla School Management System
## Updated After SRS Review + Docker VPS + Starter Code Audit

---

## 1. Library Plan (Updated)

### ✅ Sudah Terinstall
| Library | Kegunaan |
|---------|----------|
| `filament/filament ^5.5` | Admin panel |
| `spatie/laravel-permission` | RBAC |
| `spatie/laravel-activitylog` | Activity log |
| `maatwebsite/excel` | Import/Export Excel |
| `mallardduck/blade-lucide-icons` | Ikon |
| `livewire/livewire ^4.2` | Reaktivitas |
| `spatie/laravel-pdf ^2.5` | PDF Raport |
| `leandrocfe/filament-apex-charts ^5.1` | Dashboard Charts |
| `spatie/laravel-medialibrary ^11.21` | Media/Upload |
| `pestphp/pest ^3.8` | Testing |

### 🔴 Masih Perlu Diinstall

#### AI Assistant — `prism-php/prism`
```bash
composer require prism-php/prism
php artisan vendor:publish --tag=prism-config
```
**Providers yang didukung:** OpenAI, Anthropic (Claude), Google Gemini, Ollama (lokal), Mistral, Groq, DeepSeek, xAI, OpenRouter
**Cara ganti provider:** Hanya ubah config/env, kode aplikasi tidak berubah.

> [!NOTE]
> `laravel/ai` (official Laravel AI package, early 2026) menggunakan Prism sebagai backbone — ini sudah jadi standar resmi Laravel.

---

### 🔴 Wajib Diinstall

#### PDF — Raport Dinamis dengan `spatie/laravel-pdf`
> **Package modern dari Spatie** yang menggunakan arsitektur **driver-based** — satu package, bisa ganti engine tanpa ubah kode aplikasi.

```bash
composer require spatie/laravel-pdf
```

**Pilih driver sesuai infrastruktur:**

| Driver | Cara Dapat | Cocok Untuk |
|--------|------------|-------------|
| **Gotenberg** ⭐ | Docker container terpisah | VPS Docker — **Rekomendasi** |
| **Browsershot** | Node.js + Chromium lokal di container | VPS jika sudah ada Node |
| **WeasyPrint** | Install WeasyPrint di container | Layout print kompleks |
| **Cloudflare** | API key Cloudflare | Tanpa server dependency |
| **dompdf** | Pure PHP, zero deps | Fallback sederhana |

**Setup Gotenberg di Docker Compose** (rekomendasi untuk proyek ini):
```yaml
# docker-compose.yml
services:
  gotenberg:
    image: gotenberg/gotenberg:8
    ports:
      - "3000:3000"
```

```bash
# .env
PDF_DRIVER=gotenberg
GOTENBERG_URL=http://gotenberg:3000
```

Keuntungan Gotenberg: CSS modern penuh (Chromium), isolated container, tidak butuh Node.js di app container.

---

#### Chart Dashboard
```bash
composer require leandrocfe/filament-apex-charts
```

---

#### Media Library — Upload File Terpusat
```bash
composer require spatie/laravel-medialibrary
composer require "filament/spatie-laravel-media-library-plugin:^3.3"
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="migrations"
php artisan migrate
```

---

#### PDF Builder — Report Template Renderer
Karena template raport harus **drag & drop dan dinamis**, kita butuh:
```bash
npm install @dnd-kit/core @dnd-kit/sortable
# atau jika pakai Alpine.js Sortable yang sudah ada — skip ini
```

---

#### Dev Tools
```bash
composer require pestphp/pest pestphp/pest-plugin-laravel --dev
./vendor/bin/pest --init
```

---

#### Opsional
```bash
# Image resizing untuk foto siswa
composer require intervention/image

# Query builder untuk API filter
composer require spatie/laravel-query-builder
```

---

## 2. SRS Feature Gap Analysis

Berdasarkan SRS v1.0 Final, berikut adalah status setiap FR:

| FR | Fitur | Status | Catatan |
|----|-------|--------|---------|
| FR-01 | Authentication (email/username) | ✅ Done | Login custom sudah ada |
| FR-02 | Authorization RBAC | ✅ Done | Spatie Permission, Policies |
| FR-02a | *Reset Password oleh Admin* | ❌ Belum | SRS butuh admin bisa reset password user lain |
| FR-03 | User Management CRUD | ✅ Done | UserResource lengkap |
| FR-04 | Role & Permission Management | ✅ Done | RoleResource + PermissionResource |
| FR-05 | School Settings | ✅ Done | ManageSchoolProfile (single-page) |
| FR-05a | *Format dokumen, tanda tangan default* | ❌ Belum | Belum ada field ini di SchoolProfile |
| FR-06 | Academic Period (Tahun Ajaran + Semester) | ✅ Done | AcademicYearResource + SemesterResource |
| FR-06a | *Satu semester aktif dalam satu waktu* | ⚠️ Parsial | Ada toggle is_active tapi tidak ada enforcement "only one active" |
| FR-07 | Curriculum Version Management | ✅ Done | CurriculumVersionResource |
| FR-07a | *Clone versi dari template* | ⚠️ Parsial | Ada `cloned_from_id` field tapi belum ada service clone |
| FR-08 | Dynamic Admin Rule Management | ✅ Done | CurriculumRuleGroup + CurriculumRule |
| FR-09 | Assessment Component Management | ✅ Done | AssessmentComponentResource |
| FR-09a | *Validasi total bobot 100%* | ❌ Belum | Tidak ada validasi bobot sum |
| FR-10 | Formula / Scoring Rule Management | ⚠️ Parsial | AssessmentFormulaResource ada, tapi: |
| FR-10a | *Preview/simulasi formula* | ❌ Belum | Tidak ada simulasi kalkulasi |
| FR-11 | Report Template Management | ⚠️ Parsial | Resource ada, tapi: |
| FR-11a | *Drag & Drop urutan section* | ❌ Belum | Hanya input sort_order manual |
| FR-11b | *Preview template raport* | ❌ Belum | Tidak ada halaman preview |
| FR-12 | Teaching Device Schema Management | ✅ Done | TeachingDeviceSchemaResource + Fields |
| FR-13 | Scheduling Config — Time Slot | ⚠️ Parsial | SchedulingConfigResource ada, tapi time slot belum di-link ke Builder |
| FR-14 | Draft/Publish/Archive Workflow | ⚠️ Parsial | Status field ada di semua model, tapi tidak ada tombol Publish/Archive yang proper |
| FR-15 | Audit Log | ✅ Done | AuditLog + Observers |
| FR-16 | Admin Dashboard | ⚠️ Parsial | 4 widget dasar ada, belum ada chart, belum role-aware |

---

## 3. Starter Directories — Yang Harus Diisi

Berdasarkan struktur folder yang sudah dibuat tapi masih kosong:

### 🔴 Prioritas Tinggi

| Direktori | File yang Perlu Dibuat |
|-----------|----------------------|
| `app/Services/Assessment/` | `AssessmentCalculationService.php`, `FormulaPreviewService.php` |
| `app/Services/Curriculum/` | `CurriculumPublishService.php`, `CurriculumCloneService.php` |
| `app/Services/Report/` | `ReportRenderService.php`, `ReportPdfService.php` |
| `app/Jobs/Report/` | `GenerateReportPdfJob.php` |
| `app/Jobs/Curriculum/` | `PublishCurriculumVersionJob.php` |
| `app/Livewire/Report/` | `ReportBuilderCanvas.php` (drag & drop sections) |
| `app/Livewire/Assessment/` | `FormulaSimulator.php` |

### 🟠 Prioritas Sedang

| Direktori | File yang Perlu Dibuat |
|-----------|----------------------|
| `app/Livewire/Scheduling/` | `TimeSlotManager.php` |
| `app/Notifications/System/` | `SystemSettingChanged.php` |
| `app/Listeners/Versioning/` | `HandlePublishVersion.php` |
| `app/Rules/Assessment/` | `WeightSumMustBe100.php` |
| `app/Rules/Scheduling/` | `NoTeacherConflict.php` |
| `app/ViewModels/Dashboard/` | `DashboardSummaryViewModel.php` |
| `app/ViewModels/Report/` | `ReportPreviewViewModel.php` |

### 🟡 Prioritas Rendah

| Direktori | File yang Perlu Dibuat |
|-----------|----------------------|
| `app/Http/Controllers/Api/` | `StudentController.php`, `ScheduleController.php` |
| `app/Http/Requests/Assessment/` | `StoreGradeRequest.php` |
| `app/Http/Resources/` | `StudentResource.php`, `ScheduleResource.php` |

---

## 4. Relasi Fitur — Dependency Graph

```
Curriculum Version (FR-07)
├── Assessment Components (FR-09)
│   └── Assessment Formula (FR-10) ← depends on Components
│       └── [Formula Preview] ← depends on Formula
├── Report Template (FR-11)
│   ├── Report Sections
│   ├── Report Fields
│   └── [Drag & Drop Builder] ← depends on Report Template
├── Teaching Device Schema (FR-12)
│   └── Teaching Device Fields
└── Scheduling Config (FR-13)
    └── Time Slots
        └── Lesson Schedule (Builder) ← depends on Time Slots

Academic Year (FR-06)
├── Semester ← "only one active" constraint needed
├── Classroom
│   ├── Homeroom Teacher (Wali Kelas)
│   └── Student (via StudentClassroom)
└── Scheduling Config

Student
├── StudentClassroom (enrollment)
├── [Student Grade] ← MISSING TABLE
│   ├── depends on AssessmentComponent
│   └── depends on AssessmentFormula
└── [Report Generation] ← MISSING
    └── depends on ReportTemplate + StudentGrade
```

---

## 5. Filament v5 Conflict Patterns

Berdasarkan pengalaman sebelumnya, berikut adalah pola yang harus DIHINDARI di Filament v5:

### ❌ Yang Sudah Terjadi / Pattern Berbahaya

```php
// ❌ SALAH - Filament v4 style
use Filament\Forms\Components\Section;

// ✅ BENAR - Filament v5
use Filament\Schemas\Components\Section;
```

```php
// ❌ SALAH - ?string untuk navigationGroup
protected static ?string $navigationGroup = 'Jadwal';

// ✅ BENAR
protected static string|\UnitEnum|null $navigationGroup = 'Jadwal';
```

```php
// ❌ SALAH - static $subjects = [];
public static array $subjects = [];

// ✅ BENAR - Livewire public property
public array $subjects = [];
```

```php
// ❌ SALAH - form() method dengan Form return
public function form(Form $form): Form

// ✅ BENAR - Filament v5 Schema
public function form(Schema $schema): Schema
```

### ⚠️ Risky Areas di Codebase Saat Ini
1. **`SchedulingConfigResource`** — belum ada toggle "Jadikan Aktif" → satu yang aktif sekaligus (harus di-implement)
2. **`SemesterResource`** — ada `is_active` toggle tapi tidak ada logic force single active
3. **`AcademicYearResource`** — sama dengan Semester
4. **Custom Pages** tanpa `canAccess()` — sudah diperbaiki untuk 3 page, tapi perlu audit semua resource apakah Policy sudah ter-assign
5. **`AssessmentFormulaResource`** — ada `formula_json` column tapi tidak ada builder/parser untuk JSON formula

---

## 7. Modul Baru: Absensi (Attendance)

### Tabel Baru
```sql
-- attendances
id, student_id (FK), classroom_id (FK), academic_year_id (FK),
date DATE, status ENUM(hadir,izin,sakit,alpha), notes TEXT NULL,
recorded_by (FK users), timestamps
```

### File yang Dibuat
| File | Keterangan |
|------|------------|
| `database/migrations/..._create_attendances_table.php` | Tabel absensi |
| `app/Models/Attendance.php` | Model + relationships |
| `app/Services/Assessment/AttendanceService.php` | Logic bulk input, rekap, persentase |
| `app/Filament/Pages/AttendancePage.php` | Custom Page: input absensi harian per kelas |
| `app/Filament/Resources/Attendances/` | Resource: riwayat absensi, filter per siswa/kelas |
| `app/Exports/AttendanceSummaryExport.php` | Export rekap absensi ke Excel |

### UI Flow
```
[Wali Kelas]
  → Pilih Kelas & Tanggal
  → Tabel grid: semua siswa, klik status tiap baris (hadir/izin/sakit/alpha)
  → Submit → AttendanceService::recordBulk()
  → Otomatis hitung % kehadiran per siswa
```

### Relasi ke Fitur Lain
- Absensi **masuk ke Raport** — section absensi di ReportTemplate
- Absensi bisa diakses AI Assistant untuk memberikan insight ("siswa X sering alpha minggu ini")
- Wali Kelas hanya bisa input absensi kelasnya sendiri (`homeroom_teacher_id`)

---

## 8. Modul Baru: AI Assistant

### Library: `prism-php/prism`
Unified interface — 1 kode untuk semua provider AI.

```bash
composer require prism-php/prism
php artisan vendor:publish --tag=prism-config
```

### Providers yang Didukung
| Provider | Model Contoh |
|----------|--------------|
| OpenAI | gpt-4o, gpt-4.1, o1, o3-mini |
| Anthropic | claude-opus-4, claude-sonnet-4-5 |
| Google Gemini | gemini-2.5-pro, gemini-2.0-flash |
| Ollama | llama3, mistral (lokal/self-hosted) |
| Groq | llama-3.3-70b-versatile |
| OpenRouter | semua model via 1 API |
| DeepSeek | deepseek-chat, deepseek-reasoner |
| xAI | grok-3 |

### Arsitektur

```
SystemSetting (admin panel)
  ai_provider     = "openai" | "anthropic" | "gemini" | "ollama" | ...
  ai_model        = "gpt-4o" | "claude-opus-4" | ...
  ai_api_key      = "sk-..." (encrypted)
  ai_base_url     = "http://ollama:11434" (untuk Ollama lokal)
  ai_system_prompt = (context tentang sekolah, kurikulum, aturan dinamis)
  ai_temperature  = 0.7
  ai_enabled      = true/false
  ai_allowed_roles = ["Super Admin", "Waka Kurikulum", "Kepala Sekolah"]
```

```
AIAssistantService
  → resolveProvider()  — baca SystemSetting, build Prism provider instance
  → buildSystemContext() — inject data dinamis sekolah (kurikulum aktif, formula, aturan, jadwal)
  → chat(string $message, array $history): string
  → streamChat(string $message, array $history): Generator
```

### Context Dinamis (Kunci Fitur)
AI tidak hanya tahu informasi umum — AI di-inject context sekolah:
```
[System Prompt]
Kamu adalah asisten kurikulum untuk {nama_sekolah}.
Kurikulum aktif: {curriculum_version.name}
Komponen penilaian: [{assessment_components}]
Formula nilai: [{active_formula}]
Aturan dinamis: [{curriculum_rules}]
Tahun ajaran: {active_academic_year}
Semester: {active_semester}

// Jika user bertanya tentang jadwal:
Jadwal kelas ini minggu ini: [{lesson_schedules}]

// Jika user adalah Wali Kelas:
Siswa di kelasmu: [{students_in_homeroom}]
```

### File yang Dibuat
| File | Keterangan |
|------|------------|
| `app/Services/AI/AIAssistantService.php` | Core logic: provider resolver, context builder, chat |
| `app/Services/AI/AIContextBuilder.php` | Build system prompt dinamis dari DB |
| `app/Services/AI/Providers/` | (kosong — semua via Prism unified API) |
| `app/Filament/Pages/AIAssistantPage.php` | Livewire chat UI di panel admin |
| `app/Livewire/AIChat.php` | Streaming chat component |
| `app/Models/AIConversation.php` | Simpan riwayat percakapan |
| `database/migrations/..._create_ai_conversations_table.php` | History tabel |
| `resources/views/filament/pages/ai-assistant-page.blade.php` | Chat UI blade |

### Pengaturan di Admin (SystemSetting Tambahan)
Admin bisa ubah provider/model **tanpa deploy ulang**:
```
AI Settings section di ManageSchoolProfile atau SystemSettings:
  - Provider dropdown (OpenAI / Anthropic / Gemini / Ollama / Groq / DeepSeek / xAI / OpenRouter)
  - Model input (text, sesuai provider yang dipilih)
  - API Key (encrypted, masked)
  - Base URL (untuk Ollama self-hosted)
  - Temperature slider (0.0 - 1.0)
  - System Prompt tambahan (admin bisa tambah instruksi custom)
  - Aktifkan/Nonaktifkan toggle
  - Role yang bisa akses (multiselect)
```

### UI Chat (Notion/Linear-inspired)
```
┌─────────────────────────────────────────────┐
│ 🤖 AI Kurikulum Assistant         [Setting] │
│ Model: GPT-4o via OpenAI          [Aktif ✓] │
├─────────────────────────────────────────────┤
│                                             │
│  [User] Berapa total bobot mapel MTK?       │
│                                             │
│  [AI] Berdasarkan formula nilai aktif       │
│  "Kurikulum Merdeka 2024", Matematika       │
│  memiliki bobot: PH 40%, PTS 30%, PAS 30%  │
│  Total: 100% ✓                              │
│                                             │
├─────────────────────────────────────────────┤
│ [Ketik pesan...] [Saran Cepat ▼]  [Kirim ▶]│
└─────────────────────────────────────────────┘
```

### canAccess() Guard
```php
public static function canAccess(): bool
{
    $allowedRoles = SystemSetting::getValue('ai_allowed_roles', ['Super Admin']);
    return auth()->user()->hasAnyRole($allowedRoles) &&
           (bool) SystemSetting::getValue('ai_enabled', false);
}
```

---


### Minggu 1 (Foundation & Quick Wins)
1. **Install libraries** — Browsershot, ApexCharts, MediaLibrary, Pest
2. **SystemSetting Cache Flushing** — `SystemSettingObserver` + `SchoolHelper::clearCache()`
3. **Single Active Enforcement** — Semester & AcademicYear: hanya 1 aktif dalam satu waktu
4. **Reset Password oleh Admin** — Tambah Action di UserResource
5. **Assessment Weight Validation** — `WeightSumMustBe100` Rule

### Minggu 2 (Core Modules)
6. **Time Slot Integration ke Jadwal Builder** — link slot waktu ke kartu jadwal
7. **Formula Preview/Simulator** — Livewire component dengan input sample nilai
8. **Curriculum Clone Service** — tombol "Clone dari Template"
9. **Curriculum Publish Action** — tombol Publish + Archive proper di resource

### Minggu 3 (Raport & Assessment Engine)
10. **Tabel `student_grades`** — migrasi + model + seeder
11. **Grade Input Page** — grid input nilai per kelas/mapel (Livewire)
12. **AssessmentCalculationService** — hitung nilai akhir pakai formula aktif
13. **Report Template Drag & Drop Builder** — Livewire + SortableJS sections
14. **Report Preview** — render Blade template dari JSON config
15. **PDF Export** — Browsershot generate PDF dari rendered template

### Minggu 4 (Role Pages & Dashboard)
16. **Dashboard Charts** — ApexCharts widget (siswa aktif, distribusi nilai, jadwal)
17. **Wali Kelas Page** — daftar siswa, absensi, catatan
18. **Kepala Sekolah Page** — Dashboard read-only ringkasan
19. **Teaching Device Fill Page** — Guru mengisi perangkat ajar

> [!IMPORTANT]
> **Konfirmasi Library:** Apakah menggunakan **Browsershot (Puppeteer)** untuk PDF, atau cukup **dompdf** dulu dan nanti di-upgrade? Browsershot butuh pastikan image Docker punya Node.js + Chromium.

> [!NOTE]
> Semua direktori starter code (`app/Services/Assessment/`, `app/Livewire/Report/`, dll.) sudah ada strukturnya — tinggal diisi file PHP-nya sesuai urutan eksekusi di atas.
