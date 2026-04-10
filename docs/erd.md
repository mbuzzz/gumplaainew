# ERD — Sistem Administrasi Kurikulum Sekolah Dinamis
## Single School Edition — Laravel Based

---

# 1. Pendahuluan

Dokumen ini berisi **Entity Relationship Diagram (ERD)** untuk sistem **Administrasi Kurikulum Sekolah Dinamis** dengan fokus:

- single school
- admin system
- Laravel-based
- dynamic configuration
- versioning
- draft / publish / archive
- siap dikembangkan ke fase lanjutan

ERD ini dirancang agar:

- struktur data inti tetap relational
- bagian dinamis tetap fleksibel
- rule administrasi tidak hardcoded
- konfigurasi bisa dikelola oleh pihak sekolah
- versi aktif tidak rusak saat ada perubahan baru

---

# 2. Prinsip Desain ERD

## 2.1 Prinsip Utama
- Sistem saat ini hanya untuk **1 sekolah**
- Tidak menggunakan tabel `tenants` pada fase awal
- Struktur tetap disiapkan agar nanti bisa diperluas ke multi-tenant
- Data inti memakai tabel relational
- Data konfigurasi dinamis memakai kombinasi relational + JSON
- Modul penting wajib mendukung versioning
- Publish tidak meng-overwrite data aktif secara langsung
- Audit perubahan harus dapat dilacak

## 2.2 Konsep Arsitektur Data
ERD dibagi menjadi beberapa domain utama:

1. Sistem & akses
2. Profil sekolah & periode akademik
3. Kurikulum & versioning
4. Penilaian
5. Raport
6. Perangkat pembelajaran
7. Konfigurasi jadwal
8. Audit & activity log

---

# 3. Daftar Tabel

## 3.1 Domain Sistem & Akses
- `users`
- `roles`
- `permissions`
- `role_has_permissions`
- `model_has_roles`
- `model_has_permissions`

## 3.2 Domain Profil Sekolah
- `school_profiles`
- `academic_years`
- `semesters`
- `system_settings`

## 3.3 Domain Kurikulum
- `curriculum_versions`
- `curriculum_rule_groups`
- `curriculum_rules`
- `published_versions`

## 3.4 Domain Penilaian
- `assessment_components`
- `assessment_formulas`
- `assessment_formula_components`

## 3.5 Domain Raport
- `report_templates`
- `report_template_sections`
- `report_template_fields`

## 3.6 Domain Perangkat Pembelajaran
- `teaching_device_schemas`
- `teaching_device_fields`

## 3.7 Domain Jadwal
- `scheduling_configs`
- `scheduling_time_slots`
- `scheduling_constraints`

## 3.8 Domain Audit
- `audit_logs`
- `activity_logs`

---

# 4. Struktur Tabel Detail

---

## 4.1 users

Menyimpan akun pengguna sistem.

### Kolom:
- `id` BIGINT PK
- `name` VARCHAR
- `username` VARCHAR UNIQUE
- `email` VARCHAR UNIQUE
- `password` VARCHAR
- `avatar` VARCHAR NULL
- `is_active` BOOLEAN DEFAULT true
- `last_login_at` DATETIME NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Keterangan:
Digunakan untuk user seperti:
- admin sekolah
- waka kurikulum
- kepala sekolah

---

## 4.2 roles

Role user.

### Kolom:
- `id` BIGINT PK
- `name` VARCHAR
- `guard_name` VARCHAR
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

## 4.3 permissions

Permission per modul/aksi.

### Kolom:
- `id` BIGINT PK
- `name` VARCHAR
- `guard_name` VARCHAR
- `group_name` VARCHAR NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

## 4.4 role_has_permissions

Pivot antara role dan permission.

### Kolom:
- `permission_id` BIGINT FK
- `role_id` BIGINT FK

---

## 4.5 model_has_roles

Pivot antara model user dan role.

### Kolom:
- `role_id` BIGINT FK
- `model_type` VARCHAR
- `model_id` BIGINT

---

## 4.6 model_has_permissions

Pivot antara model user dan permission langsung.

### Kolom:
- `permission_id` BIGINT FK
- `model_type` VARCHAR
- `model_id` BIGINT

---

## 4.7 school_profiles

Profil sekolah.

### Kolom:
- `id` BIGINT PK
- `school_name` VARCHAR
- `school_npsn` VARCHAR NULL
- `school_address` TEXT NULL
- `school_phone` VARCHAR NULL
- `school_email` VARCHAR NULL
- `principal_name` VARCHAR NULL
- `vice_curriculum_name` VARCHAR NULL
- `logo_path` VARCHAR NULL
- `website` VARCHAR NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Keterangan:
Karena single school, tabel ini idealnya berisi 1 record utama.

---

## 4.8 academic_years

Data tahun ajaran.

### Kolom:
- `id` BIGINT PK
- `name` VARCHAR
- `start_date` DATE
- `end_date` DATE
- `is_active` BOOLEAN DEFAULT false
- `description` TEXT NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh:
- `2026/2027`

---

## 4.9 semesters

Data semester.

### Kolom:
- `id` BIGINT PK
- `academic_year_id` BIGINT FK
- `name` VARCHAR
- `start_date` DATE
- `end_date` DATE
- `is_active` BOOLEAN DEFAULT false
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh:
- Ganjil
- Genap

---

## 4.10 system_settings

Pengaturan sistem global.

### Kolom:
- `id` BIGINT PK
- `key` VARCHAR UNIQUE
- `value` TEXT NULL
- `type` VARCHAR
- `group_name` VARCHAR NULL
- `is_public` BOOLEAN DEFAULT false
- `description` TEXT NULL
- `updated_by` BIGINT FK NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh key:
- `active_academic_year_id`
- `active_semester_id`
- `date_format`
- `document_prefix`
- `default_signature_name`

---

## 4.11 curriculum_versions

Versi kurikulum.

### Kolom:
- `id` BIGINT PK
- `name` VARCHAR
- `code` VARCHAR
- `version_number` INT
- `status` VARCHAR
- `description` TEXT NULL
- `effective_date` DATE NULL
- `cloned_from_id` BIGINT FK NULL
- `published_at` DATETIME NULL
- `published_by` BIGINT FK NULL
- `created_by` BIGINT FK NULL
- `updated_by` BIGINT FK NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Nilai `status`:
- `draft`
- `published`
- `archived`

---

## 4.12 curriculum_rule_groups

Kelompok rule di dalam satu versi kurikulum.

### Kolom:
- `id` BIGINT PK
- `curriculum_version_id` BIGINT FK
- `name` VARCHAR
- `code` VARCHAR
- `description` TEXT NULL
- `sort_order` INT DEFAULT 0
- `is_active` BOOLEAN DEFAULT true
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh group:
- assessment
- report
- teaching_device
- scheduling
- terminology

---

## 4.13 curriculum_rules

Rule dinamis per group.

### Kolom:
- `id` BIGINT PK
- `curriculum_rule_group_id` BIGINT FK
- `rule_key` VARCHAR
- `rule_name` VARCHAR
- `rule_type` VARCHAR
- `rule_value_json` JSON
- `description` TEXT NULL
- `sort_order` INT DEFAULT 0
- `is_required` BOOLEAN DEFAULT false
- `is_active` BOOLEAN DEFAULT true
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh `rule_type`:
- text
- boolean
- number
- json
- array
- formula_ref
- template_ref

---

## 4.14 published_versions

Penanda versi aktif per modul.

### Kolom:
- `id` BIGINT PK
- `module_name` VARCHAR
- `reference_id` BIGINT
- `reference_type` VARCHAR
- `published_at` DATETIME
- `published_by` BIGINT FK NULL
- `notes` TEXT NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh `module_name`:
- curriculum
- assessment_formula
- report_template
- teaching_schema
- scheduling_config

---

# 5. Modul Penilaian

---

## 5.1 assessment_components

Komponen penilaian.

### Kolom:
- `id` BIGINT PK
- `curriculum_version_id` BIGINT FK
- `name` VARCHAR
- `code` VARCHAR
- `component_type` VARCHAR
- `weight` DECIMAL(5,2)
- `sort_order` INT DEFAULT 0
- `is_required` BOOLEAN DEFAULT false
- `is_active` BOOLEAN DEFAULT true
- `description` TEXT NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh:
- Tugas
- Asesmen Harian
- PTS
- PAS
- Projek
- Sikap

---

## 5.2 assessment_formulas

Formula penilaian.

### Kolom:
- `id` BIGINT PK
- `curriculum_version_id` BIGINT FK
- `name` VARCHAR
- `code` VARCHAR
- `formula_type` VARCHAR
- `formula_json` JSON
- `description` TEXT NULL
- `status` VARCHAR
- `version_number` INT
- `published_at` DATETIME NULL
- `published_by` BIGINT FK NULL
- `created_by` BIGINT FK NULL
- `updated_by` BIGINT FK NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh `formula_type`:
- weighted_average
- fixed_rule
- custom

---

## 5.3 assessment_formula_components

Relasi formula dengan komponen nilai.

### Kolom:
- `id` BIGINT PK
- `assessment_formula_id` BIGINT FK
- `assessment_component_id` BIGINT FK
- `weight_override` DECIMAL(5,2) NULL
- `sort_order` INT DEFAULT 0
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

# 6. Modul Raport

---

## 6.1 report_templates

Template raport.

### Kolom:
- `id` BIGINT PK
- `curriculum_version_id` BIGINT FK
- `name` VARCHAR
- `code` VARCHAR
- `description` TEXT NULL
- `layout_type` VARCHAR
- `layout_json` JSON NULL
- `status` VARCHAR
- `version_number` INT
- `published_at` DATETIME NULL
- `published_by` BIGINT FK NULL
- `created_by` BIGINT FK NULL
- `updated_by` BIGINT FK NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

## 6.2 report_template_sections

Section di dalam template raport.

### Kolom:
- `id` BIGINT PK
- `report_template_id` BIGINT FK
- `section_key` VARCHAR
- `section_name` VARCHAR
- `section_type` VARCHAR
- `sort_order` INT DEFAULT 0
- `is_active` BOOLEAN DEFAULT true
- `config_json` JSON NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh section:
- student_identity
- score_summary
- description
- attendance
- extracurricular
- homeroom_notes

---

## 6.3 report_template_fields

Field di dalam section raport.

### Kolom:
- `id` BIGINT PK
- `report_template_section_id` BIGINT FK
- `field_key` VARCHAR
- `field_label` VARCHAR
- `field_type` VARCHAR
- `data_source` VARCHAR NULL
- `sort_order` INT DEFAULT 0
- `is_required` BOOLEAN DEFAULT false
- `is_visible` BOOLEAN DEFAULT true
- `config_json` JSON NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

# 7. Modul Perangkat Pembelajaran

---

## 7.1 teaching_device_schemas

Schema perangkat pembelajaran.

### Kolom:
- `id` BIGINT PK
- `curriculum_version_id` BIGINT FK
- `name` VARCHAR
- `code` VARCHAR
- `description` TEXT NULL
- `status` VARCHAR
- `version_number` INT
- `published_at` DATETIME NULL
- `published_by` BIGINT FK NULL
- `created_by` BIGINT FK NULL
- `updated_by` BIGINT FK NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

## 7.2 teaching_device_fields

Field di dalam schema perangkat pembelajaran.

### Kolom:
- `id` BIGINT PK
- `teaching_device_schema_id` BIGINT FK
- `field_key` VARCHAR
- `field_label` VARCHAR
- `field_type` VARCHAR
- `placeholder` VARCHAR NULL
- `default_value` TEXT NULL
- `options_json` JSON NULL
- `validation_json` JSON NULL
- `sort_order` INT DEFAULT 0
- `is_required` BOOLEAN DEFAULT false
- `is_active` BOOLEAN DEFAULT true
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh `field_type`:
- text
- textarea
- select
- number
- date
- checkbox
- radio

---

# 8. Modul Jadwal

---

## 8.1 scheduling_configs

Konfigurasi utama jadwal.

### Kolom:
- `id` BIGINT PK
- `curriculum_version_id` BIGINT FK
- `name` VARCHAR
- `description` TEXT NULL
- `school_days_json` JSON NULL
- `status` VARCHAR
- `version_number` INT
- `published_at` DATETIME NULL
- `published_by` BIGINT FK NULL
- `created_by` BIGINT FK NULL
- `updated_by` BIGINT FK NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

## 8.2 scheduling_time_slots

Slot waktu jadwal.

### Kolom:
- `id` BIGINT PK
- `scheduling_config_id` BIGINT FK
- `day_name` VARCHAR
- `session_name` VARCHAR
- `start_time` TIME
- `end_time` TIME
- `sort_order` INT DEFAULT 0
- `is_break` BOOLEAN DEFAULT false
- `is_active` BOOLEAN DEFAULT true
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

## 8.3 scheduling_constraints

Constraint jadwal.

### Kolom:
- `id` BIGINT PK
- `scheduling_config_id` BIGINT FK
- `constraint_key` VARCHAR
- `constraint_name` VARCHAR
- `constraint_type` VARCHAR
- `constraint_value_json` JSON NULL
- `description` TEXT NULL
- `is_active` BOOLEAN DEFAULT true
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

### Contoh constraint:
- max_subjects_per_day
- friday_short_session
- no_class_after_time
- exam_supervisor_limit

---

# 9. Audit dan Activity Log

---

## 9.1 audit_logs

Log audit manual untuk perubahan penting.

### Kolom:
- `id` BIGINT PK
- `user_id` BIGINT FK
- `module_name` VARCHAR
- `entity_type` VARCHAR
- `entity_id` BIGINT
- `action` VARCHAR
- `before_json` JSON NULL
- `after_json` JSON NULL
- `ip_address` VARCHAR NULL
- `user_agent` TEXT NULL
- `created_at` TIMESTAMP

---

## 9.2 activity_logs

Log aktivitas sistem, bisa memakai Spatie Activitylog.

### Kolom:
- `id` BIGINT PK
- `log_name` VARCHAR NULL
- `description` TEXT
- `subject_type` VARCHAR NULL
- `subject_id` BIGINT NULL
- `causer_type` VARCHAR NULL
- `causer_id` BIGINT NULL
- `properties` JSON NULL
- `created_at` TIMESTAMP
- `updated_at` TIMESTAMP

---

# 10. Relasi Antar Tabel

## 10.1 Relasi Akses
- `users` many-to-many `roles`
- `roles` many-to-many `permissions`

## 10.2 Relasi Profil Akademik
- `academic_years` one-to-many `semesters`

## 10.3 Relasi Kurikulum
- `curriculum_versions` one-to-many `curriculum_rule_groups`
- `curriculum_rule_groups` one-to-many `curriculum_rules`

## 10.4 Relasi Penilaian
- `curriculum_versions` one-to-many `assessment_components`
- `curriculum_versions` one-to-many `assessment_formulas`
- `assessment_formulas` one-to-many `assessment_formula_components`
- `assessment_components` one-to-many `assessment_formula_components`

## 10.5 Relasi Raport
- `curriculum_versions` one-to-many `report_templates`
- `report_templates` one-to-many `report_template_sections`
- `report_template_sections` one-to-many `report_template_fields`

## 10.6 Relasi Perangkat Pembelajaran
- `curriculum_versions` one-to-many `teaching_device_schemas`
- `teaching_device_schemas` one-to-many `teaching_device_fields`

## 10.7 Relasi Jadwal
- `curriculum_versions` one-to-many `scheduling_configs`
- `scheduling_configs` one-to-many `scheduling_time_slots`
- `scheduling_configs` one-to-many `scheduling_constraints`

## 10.8 Relasi Audit
- `users` one-to-many `audit_logs`
- `users` one-to-many `published_versions`
- `users` one-to-many `system_settings` melalui `updated_by`

---

# 11. Mermaid ERD

```mermaid
erDiagram

    users {
        bigint id PK
        string name
        string username
        string email
        string password
        string avatar
        boolean is_active
        datetime last_login_at
        datetime created_at
        datetime updated_at
    }

    roles {
        bigint id PK
        string name
        string guard_name
        datetime created_at
        datetime updated_at
    }

    permissions {
        bigint id PK
        string name
        string guard_name
        string group_name
        datetime created_at
        datetime updated_at
    }

    role_has_permissions {
        bigint permission_id FK
        bigint role_id FK
    }

    model_has_roles {
        bigint role_id FK
        string model_type
        bigint model_id
    }

    model_has_permissions {
        bigint permission_id FK
        string model_type
        bigint model_id
    }

    school_profiles {
        bigint id PK
        string school_name
        string school_npsn
        text school_address
        string school_phone
        string school_email
        string principal_name
        string vice_curriculum_name
        string logo_path
        string website
        datetime created_at
        datetime updated_at
    }

    academic_years {
        bigint id PK
        string name
        date start_date
        date end_date
        boolean is_active
        text description
        datetime created_at
        datetime updated_at
    }

    semesters {
        bigint id PK
        bigint academic_year_id FK
        string name
        date start_date
        date end_date
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    system_settings {
        bigint id PK
        string key
        text value
        string type
        string group_name
        boolean is_public
        text description
        bigint updated_by FK
        datetime created_at
        datetime updated_at
    }

    curriculum_versions {
        bigint id PK
        string name
        string code
        integer version_number
        string status
        text description
        date effective_date
        bigint cloned_from_id FK
        datetime published_at
        bigint published_by FK
        bigint created_by FK
        bigint updated_by FK
        datetime created_at
        datetime updated_at
    }

    curriculum_rule_groups {
        bigint id PK
        bigint curriculum_version_id FK
        string name
        string code
        text description
        integer sort_order
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    curriculum_rules {
        bigint id PK
        bigint curriculum_rule_group_id FK
        string rule_key
        string rule_name
        string rule_type
        json rule_value_json
        text description
        integer sort_order
        boolean is_required
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    published_versions {
        bigint id PK
        string module_name
        bigint reference_id
        string reference_type
        datetime published_at
        bigint published_by FK
        text notes
        datetime created_at
        datetime updated_at
    }

    assessment_components {
        bigint id PK
        bigint curriculum_version_id FK
        string name
        string code
        string component_type
        decimal weight
        integer sort_order
        boolean is_required
        boolean is_active
        text description
        datetime created_at
        datetime updated_at
    }

    assessment_formulas {
        bigint id PK
        bigint curriculum_version_id FK
        string name
        string code
        string formula_type
        json formula_json
        text description
        string status
        integer version_number
        datetime published_at
        bigint published_by FK
        bigint created_by FK
        bigint updated_by FK
        datetime created_at
        datetime updated_at
    }

    assessment_formula_components {
        bigint id PK
        bigint assessment_formula_id FK
        bigint assessment_component_id FK
        decimal weight_override
        integer sort_order
        datetime created_at
        datetime updated_at
    }

    report_templates {
        bigint id PK
        bigint curriculum_version_id FK
        string name
        string code
        text description
        string layout_type
        json layout_json
        string status
        integer version_number
        datetime published_at
        bigint published_by FK
        bigint created_by FK
        bigint updated_by FK
        datetime created_at
        datetime updated_at
    }

    report_template_sections {
        bigint id PK
        bigint report_template_id FK
        string section_key
        string section_name
        string section_type
        integer sort_order
        boolean is_active
        json config_json
        datetime created_at
        datetime updated_at
    }

    report_template_fields {
        bigint id PK
        bigint report_template_section_id FK
        string field_key
        string field_label
        string field_type
        string data_source
        integer sort_order
        boolean is_required
        boolean is_visible
        json config_json
        datetime created_at
        datetime updated_at
    }

    teaching_device_schemas {
        bigint id PK
        bigint curriculum_version_id FK
        string name
        string code
        text description
        string status
        integer version_number
        datetime published_at
        bigint published_by FK
        bigint created_by FK
        bigint updated_by FK
        datetime created_at
        datetime updated_at
    }

    teaching_device_fields {
        bigint id PK
        bigint teaching_device_schema_id FK
        string field_key
        string field_label
        string field_type
        string placeholder
        text default_value
        json options_json
        json validation_json
        integer sort_order
        boolean is_required
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    scheduling_configs {
        bigint id PK
        bigint curriculum_version_id FK
        string name
        text description
        json school_days_json
        string status
        integer version_number
        datetime published_at
        bigint published_by FK
        bigint created_by FK
        bigint updated_by FK
        datetime created_at
        datetime updated_at
    }

    scheduling_time_slots {
        bigint id PK
        bigint scheduling_config_id FK
        string day_name
        string session_name
        time start_time
        time end_time
        integer sort_order
        boolean is_break
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    scheduling_constraints {
        bigint id PK
        bigint scheduling_config_id FK
        string constraint_key
        string constraint_name
        string constraint_type
        json constraint_value_json
        text description
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    audit_logs {
        bigint id PK
        bigint user_id FK
        string module_name
        string entity_type
        bigint entity_id
        string action
        json before_json
        json after_json
        string ip_address
        text user_agent
        datetime created_at
    }

    activity_logs {
        bigint id PK
        string log_name
        text description
        string subject_type
        bigint subject_id
        string causer_type
        bigint causer_id
        json properties
        datetime created_at
        datetime updated_at
    }

    academic_years ||--o{ semesters : has
    users }o--o{ roles : assigned
    roles }o--o{ permissions : grants

    curriculum_versions ||--o{ curriculum_rule_groups : has
    curriculum_rule_groups ||--o{ curriculum_rules : has

    curriculum_versions ||--o{ assessment_components : has
    curriculum_versions ||--o{ assessment_formulas : has
    assessment_formulas ||--o{ assessment_formula_components : has
    assessment_components ||--o{ assessment_formula_components : used_in

    curriculum_versions ||--o{ report_templates : has
    report_templates ||--o{ report_template_sections : has
    report_template_sections ||--o{ report_template_fields : has

    curriculum_versions ||--o{ teaching_device_schemas : has
    teaching_device_schemas ||--o{ teaching_device_fields : has

    curriculum_versions ||--o{ scheduling_configs : has
    scheduling_configs ||--o{ scheduling_time_slots : has
    scheduling_configs ||--o{ scheduling_constraints : has

    users ||--o{ audit_logs : creates
    users ||--o{ system_settings : updates
    users ||--o{ published_versions : publishes
    users ||--o{ curriculum_versions : creates
    users ||--o{ assessment_formulas : creates
    users ||--o{ report_templates : creates
    users ||--o{ teaching_device_schemas : creates
    users ||--o{ scheduling_configs : creates
12. Catatan Implementasi Laravel
Package yang disarankan
spatie/laravel-permission
spatie/laravel-activitylog
Enum yang disarankan
status: draft, published, archived
formula_type
field_type
constraint_type
module_name
Service / Action yang sebaiknya dipisah
publish version
clone curriculum version
clone report template
validate formula
archive version
activate academic period
13. Catatan Pengembangan Lanjutan

Jika nanti sistem berkembang menjadi SaaS multi-school, maka tabel-tabel utama dapat ditambahkan kolom:

tenant_id

Terutama pada tabel:

users
school_profiles
academic_years
semesters
curriculum_versions
assessment_components
assessment_formulas
report_templates
teaching_device_schemas
scheduling_configs
audit_logs
14. Kesimpulan

ERD ini disusun untuk menjadi fondasi sistem:

administrasi kurikulum
fleksibel
dinamis
versioned
Laravel-friendly
siap demo untuk 1 sekolah
siap dikembangkan ke sistem yang lebih besar di masa depan


