# SOFTWARE REQUIREMENTS SPECIFICATION (SRS)
# Sistem Administrasi Kurikulum Sekolah Dinamis
## Developer Draft Final — Single School Edition

---

# 1. Document Control

## 1.1 Document Information
- **Document Title**: Software Requirements Specification (SRS)
- **System Name**: Sistem Administrasi Kurikulum Sekolah Dinamis
- **Document Type**: Developer SRS
- **Version**: 1.0 Final Draft
- **Project Type**: Web Application
- **Deployment Model**: Single School / Single Tenant
- **Primary Tech Stack**: Laravel
- **Target Initial Use**: Demo, pilot project, presentasi ke sekolah

## 1.2 Purpose of This Document
Dokumen ini dibuat untuk menjadi acuan teknis tim developer dalam merancang, membangun, menguji, dan mengembangkan sistem administrasi kurikulum sekolah yang dinamis.

Dokumen ini fokus pada:
- requirement sistem
- kebutuhan modul
- alur proses
- struktur logika sistem
- kebutuhan data
- aturan teknis pengembangan
- batasan implementasi awal

## 1.3 Intended Audience
Dokumen ini ditujukan untuk:
- Software Architect
- Backend Developer
- Frontend Developer
- Fullstack Developer
- QA Engineer
- UI/UX Designer
- DevOps Engineer
- Product Owner

---

# 2. Product Overview

## 2.1 Product Background
Sekolah sering menghadapi perubahan pada:
- struktur kurikulum
- perangkat pembelajaran
- format penilaian
- formula perhitungan nilai
- format raport
- jadwal pelajaran
- pembagian pengawas ujian
- aturan administrasi akademik lainnya

Sistem akademik konvensional umumnya bersifat kaku dan hardcoded, sehingga ketika ada perubahan kebijakan atau aturan kurikulum, sekolah harus meminta developer melakukan perubahan sistem.

Produk ini dirancang untuk mengatasi masalah tersebut dengan pendekatan:
- configurable
- dynamic
- versioned
- template-based
- admin-driven

## 2.2 Product Positioning
Sistem ini **bukan ERP sekolah penuh** pada fase awal, tetapi merupakan:

> **Sistem Administrasi Kurikulum Dinamis untuk 1 Sekolah**

Fokus utama fase ini adalah membangun **admin system** yang memungkinkan sekolah, khususnya pihak waka kurikulum, mengelola aturan administrasi kurikulum secara mandiri.

## 2.3 Product Goal
Membangun sistem yang memungkinkan:
- developer membuat engine inti dan template default
- admin/waka kurikulum melakukan penyesuaian aturan dari panel admin
- perubahan aturan tidak memerlukan perubahan source code
- perubahan dapat dikontrol dengan versioning, draft, publish, dan audit log

---

# 3. Product Scope

## 3.1 In Scope (Phase 1)
Fase ini hanya mencakup **Admin System** untuk 1 sekolah.

Modul utama:
1. Authentication & Authorization
2. User Management
3. Role & Permission Management
4. School Profile & Settings
5. Academic Period Settings
6. Curriculum Version Management
7. Dynamic Administration Rule Management
8. Assessment Component Management
9. Formula / Scoring Rule Management
10. Report Template Management
11. Teaching Device Schema Management
12. Scheduling Configuration Management
13. Draft / Publish / Archive Flow
14. Audit Log
15. Dashboard Admin

## 3.2 Out of Scope (Phase Lanjutan)
Belum menjadi fokus utama pada fase ini:
- portal siswa
- portal orang tua
- mobile app
- payment / billing
- AI assistant
- marketplace template
- multi-school SaaS
- integrasi WhatsApp/email massal
- integrasi Dapodik / EMIS / pihak ketiga

---

# 4. Business Rules Summary

## 4.1 Core Business Rule
Developer membangun **system engine**, sedangkan sekolah mengelola **aturan administrasi kurikulum**.

## 4.2 Key Rules
1. Sistem hanya untuk 1 sekolah pada fase ini.
2. Semua data administrasi kurikulum harus dapat dikonfigurasi melalui admin panel.
3. Perubahan rule tidak boleh langsung overwrite versi aktif tanpa kontrol.
4. Semua perubahan konfigurasi penting harus mendukung versioning.
5. Minimal harus ada status:
   - draft
   - published
   - archived
6. User dengan role berbeda hanya boleh mengakses modul sesuai permission.
7. Waka kurikulum menjadi aktor utama untuk pengaturan rule akademik.
8. Developer hanya menyiapkan default template dan engine, bukan mengunci semua aturan.
9. Audit log wajib mencatat perubahan penting.
10. Konfigurasi aktif tidak boleh hilang saat ada perubahan versi baru.

---

# 5. User Roles

## 5.1 Super Admin / Developer
Peran implementor teknis untuk setup awal.
Hak:
- setup sistem
- seed template default
- maintenance teknis
- akses penuh pada tahap implementasi

## 5.2 Admin Sekolah
Peran operasional admin internal sekolah.
Hak:
- kelola user
- kelola role terbatas
- kelola setting sekolah
- lihat data konfigurasi
- bantu administrasi umum

## 5.3 Waka Kurikulum
Aktor utama sistem.
Hak:
- kelola kurikulum aktif
- kelola rule administrasi akademik
- kelola format penilaian
- kelola formula nilai
- kelola template raport
- kelola schema perangkat pembelajaran
- kelola konfigurasi jadwal akademik
- publish rule

## 5.4 Kepala Sekolah
Peran monitoring dan approval.
Hak:
- melihat dashboard
- melihat konfigurasi aktif
- melihat histori perubahan
- approval bila diperlukan

---

# 6. Functional Requirements

---

## FR-01 Authentication

### Description
Sistem harus menyediakan autentikasi user untuk login ke panel admin.

### Requirements
- User dapat login menggunakan email/username dan password
- User dapat logout
- Password harus di-hash
- Sistem harus mendukung session authentication Laravel
- Sistem harus menolak akses tanpa login
- Sistem harus menyediakan halaman lupa password atau reset password oleh admin

### Acceptance Criteria
- Login berhasil jika kredensial valid
- Login gagal jika kredensial salah
- Session berakhir saat logout
- User tidak dapat mengakses route protected tanpa autentikasi

---

## FR-02 Authorization

### Description
Sistem harus menyediakan otorisasi berbasis role dan permission.

### Requirements
- Setiap user memiliki minimal 1 role
- Satu user dapat memiliki lebih dari 1 role jika dibutuhkan
- Permission dapat di-assign ke role
- Akses menu, halaman, dan action harus mengikuti permission
- Middleware authorization wajib diterapkan di route dan action penting

### Acceptance Criteria
- User hanya melihat menu sesuai hak akses
- User tidak dapat mengakses action di luar permission
- Role dapat diubah oleh admin sesuai kebijakan

---

## FR-03 User Management

### Description
Sistem harus menyediakan modul manajemen user admin.

### Requirements
- CRUD user
- Upload avatar/profile photo
- Set role user
- Aktif/nonaktif user
- Reset password user
- Filter user berdasarkan role/status
- Pencarian user

### Data Minimum
- nama
- email
- username
- password
- avatar
- status aktif
- role

### Acceptance Criteria
- Admin dapat menambah user baru
- Admin dapat mengubah role user
- User nonaktif tidak dapat login

---

## FR-04 Role and Permission Management

### Description
Sistem harus menyediakan manajemen role dan permission.

### Requirements
- CRUD role
- Assign permission ke role
- Daftar permission tersedia per modul/action
- Role default harus disediakan saat instalasi awal

### Default Roles
- Admin Sekolah
- Waka Kurikulum
- Kepala Sekolah

### Acceptance Criteria
- Role baru dapat dibuat
- Permission role dapat diperbarui
- Perubahan permission langsung mempengaruhi akses user terkait

---

## FR-05 School Settings

### Description
Sistem harus menyediakan pengaturan identitas dan konfigurasi sekolah.

### Requirements
- Input identitas sekolah
- logo sekolah
- alamat
- kontak
- kepala sekolah
- waka kurikulum
- tahun ajaran aktif
- semester aktif
- format nomor dokumen
- format tanggal
- tanda tangan/pejabat default

### Acceptance Criteria
- Setting dapat disimpan dan diperbarui
- Setting aktif digunakan pada modul yang membutuhkan
- Perubahan setting tercatat di audit log

---

## FR-06 Academic Period Management

### Description
Sistem harus menyediakan pengaturan periode akademik.

### Requirements
- CRUD tahun ajaran
- CRUD semester
- Menentukan status aktif/nonaktif
- Satu tahun ajaran aktif dalam satu waktu
- Satu semester aktif dalam satu waktu

### Acceptance Criteria
- Sistem hanya mengenali 1 tahun ajaran aktif
- Sistem hanya mengenali 1 semester aktif
- Perubahan periode aktif tercatat

---

## FR-07 Curriculum Version Management

### Description
Sistem harus menyediakan manajemen versi kurikulum.

### Requirements
- Membuat kurikulum baru
- Clone dari template/default
- Menandai versi sebagai draft/published/archived
- Menyimpan metadata versi
- Menentukan kurikulum aktif
- Menyimpan deskripsi perubahan

### Data Minimum
- nama kurikulum
- kode kurikulum
- versi
- status
- deskripsi
- tanggal berlaku

### Acceptance Criteria
- Waka kurikulum dapat membuat versi baru
- Versi aktif dapat diganti dengan publish
- Versi archived tetap dapat dilihat tapi tidak diedit

---

## FR-08 Dynamic Administration Rule Management

### Description
Sistem harus menyediakan modul pengaturan rule administrasi kurikulum secara dinamis.

### Requirements
- Rule disimpan sebagai konfigurasi, bukan hardcoded
- Rule dapat dikelompokkan berdasarkan kategori
- Rule mendukung draft dan publish
- Rule dapat diaktifkan/nonaktifkan
- Rule dapat disusun ulang

### Contoh Area Rule
- komponen administrasi
- field wajib
- urutan dokumen
- nama istilah
- status field
- section aktif/nonaktif

### Acceptance Criteria
- Rule dapat dibuat dan diperbarui tanpa ubah kode
- Rule aktif digunakan oleh modul terkait
- Rule baru tidak merusak rule lama

---

## FR-09 Assessment Component Management

### Description
Sistem harus menyediakan pengelolaan komponen penilaian.

### Requirements
- CRUD komponen penilaian
- Atur nama komponen
- Atur kode komponen
- Atur bobot
- Atur urutan
- Atur status aktif
- Atur jenis komponen
- Dapat dikelompokkan per versi kurikulum

### Contoh
- Tugas
- Asesmen Harian
- PTS
- PAS
- Projek
- Sikap

### Acceptance Criteria
- Komponen dapat ditambah/dihapus pada draft
- Total bobot dapat divalidasi sesuai aturan
- Komponen aktif dapat dipakai untuk formula nilai

---

## FR-10 Formula / Scoring Rule Management

### Description
Sistem harus menyediakan pengelolaan formula perhitungan nilai.

### Requirements
- Formula harus configurable
- Formula dapat terkait dengan komponen penilaian
- Formula dapat memiliki versi
- Sistem harus menyediakan preview/simulasi hasil formula
- Formula minimal mendukung weighted calculation

### Minimal Formula Support
- weighted average
- manual fixed rule
- custom formula structure

### Acceptance Criteria
- Waka kurikulum dapat membuat formula baru
- Formula dapat diuji dengan sample data
- Formula published menjadi formula aktif

---

## FR-11 Report Template Management

### Description
Sistem harus menyediakan pengelolaan template raport secara dinamis.

### Requirements
- CRUD template raport
- Menambah section raport
- Mengatur urutan section
- Mengaktifkan / menonaktifkan section
- Menentukan field yang tampil
- Preview template raport
- Menentukan template aktif

### Contoh Section
- identitas siswa
- ringkasan nilai
- deskripsi
- absensi
- catatan wali kelas
- ekstrakurikuler

### Acceptance Criteria
- Template dapat diubah tanpa ubah source code
- Template aktif dapat ditandai
- Versi template lama tetap tersimpan

---

## FR-12 Teaching Device Schema Management

### Description
Sistem harus menyediakan pengelolaan schema perangkat pembelajaran.

### Requirements
- Mengatur struktur field perangkat pembelajaran
- Menentukan label field
- Menentukan tipe field
- Menentukan wajib/tidak wajib
- Menentukan urutan field
- Menentukan field aktif/nonaktif
- Mendukung field custom

### Contoh Tipe Field
- text
- textarea
- select
- number
- date
- checkbox
- radio

### Acceptance Criteria
- Waka kurikulum dapat mengubah field perangkat ajar
- Field baru dapat ditambahkan
- Schema aktif dapat digunakan modul lanjutan di masa depan

---

## FR-13 Scheduling Configuration Management

### Description
Sistem harus menyediakan konfigurasi dasar untuk penjadwalan akademik.

### Requirements
- Mengatur hari aktif sekolah
- Mengatur jam pelajaran
- Mengatur slot waktu
- Mengatur batas sesi
- Mengatur constraint dasar
- Mengatur kategori jadwal

### Acceptance Criteria
- Konfigurasi jadwal dapat disimpan
- Slot jam dapat ditambah/hapus
- Config dapat digunakan di fase lanjutan modul jadwal

---

## FR-14 Draft / Publish / Archive Workflow

### Description
Setiap konfigurasi penting harus mendukung alur draft, publish, dan archive.

### Requirements
- Data konfigurasi tidak langsung overwrite versi aktif
- Draft dapat diedit
- Published menjadi versi aktif
- Archived tidak aktif tapi masih tersimpan
- Publish harus mencatat siapa dan kapan

### Acceptance Criteria
- Draft tidak mempengaruhi sistem aktif
- Publish mengganti versi aktif dengan aman
- Archived dapat diakses untuk histori

---

## FR-15 Audit Log

### Description
Sistem harus mencatat perubahan penting pada seluruh modul utama.

### Requirements
- Mencatat user
- mencatat waktu
- mencatat modul
- mencatat action
- mencatat before/after bila relevan
- mendukung filtering

### Action yang Dicatat
- login/logout
- tambah/edit/hapus user
- perubahan role
- perubahan setting sekolah
- perubahan kurikulum
- perubahan rule
- publish konfigurasi

### Acceptance Criteria
- Perubahan penting tampil pada audit log
- Audit log dapat dicari/filter
- Audit log tidak dapat diubah oleh user biasa

---

## FR-16 Admin Dashboard

### Description
Sistem harus menyediakan dashboard admin untuk ringkasan informasi.

### Requirements
- Ringkasan user
- ringkasan role
- kurikulum aktif
- draft pending
- perubahan terakhir
- activity log summary

### Acceptance Criteria
- Dashboard tampil setelah login
- Data dashboard mengikuti role user
- Dashboard menampilkan informasi sistem terkini

---

# 7. Non-Functional Requirements

## NFR-01 Performance
- Halaman dashboard harus dimuat dalam waktu wajar
- Response rata-rata target < 3 detik pada penggunaan normal
- Query list harus mendukung pagination
- Query berat harus dioptimasi dengan indexing dan eager loading

## NFR-02 Security
- Password wajib di-hash
- CSRF protection aktif
- Validasi input wajib di backend
- Authorization wajib di setiap action sensitif
- Upload file harus divalidasi tipe dan ukuran
- Audit log wajib untuk aksi kritis

## NFR-03 Reliability
- Sistem harus stabil untuk pemakaian admin harian
- Error harus dicatat di log
- Data konfigurasi penting tidak boleh hilang saat update
- Backup database harus memungkinkan dilakukan rutin

## NFR-04 Maintainability
- Kode harus modular
- Penamaan harus konsisten
- Setiap modul dipisah secara jelas
- Business logic tidak ditaruh di view
- Service layer direkomendasikan untuk logic inti
- Migration dan seeder harus terstruktur

## NFR-05 Scalability
- Walau hanya untuk 1 sekolah saat ini, struktur kode harus memungkinkan ekspansi ke multi-tenant di masa depan
- Struktur permission dan config harus tetap extensible

## NFR-06 Usability
- Panel admin harus mudah digunakan
- Form harus jelas
- Navigasi harus sederhana
- Bahasa sistem menggunakan bahasa Indonesia yang mudah dipahami user sekolah

---

# 8. Recommended Technical Architecture

## 8.1 Backend
- Laravel 12
- PHP 8.3

## 8.2 Database
- PostgreSQL direkomendasikan
- MySQL dapat menjadi alternatif

## 8.3 Frontend Rendering
- Blade
- Livewire
- Alpine.js

## 8.4 Admin Panel
- Filament direkomendasikan untuk mempercepat development admin system

## 8.5 Queue / Async
- Laravel Queue
- database queue untuk awal
- Redis opsional jika skala meningkat

## 8.6 Storage
- local storage untuk demo awal
- S3 compatible untuk next phase

## 8.7 Authentication
- Laravel native auth / starter kit
- Session-based authentication

## 8.8 Authorization
- Policy / Gate / permission package sesuai standar Laravel

---

# 9. Suggested Laravel Package Stack

## Core
- laravel/framework
- livewire/livewire
- filament/filament

## Auth & Permission
- spatie/laravel-permission

## Logging / Activity
- spatie/laravel-activitylog

## Media / File
- spatie/laravel-medialibrary (opsional)

## Excel / Import Export
- maatwebsite/excel (untuk fase berikutnya atau bila diperlukan awal)

## Debug / Dev
- laravel/pint
- laravel/debugbar
- barryvdh/laravel-ide-helper (opsional)
- pestphp/pest atau phpunit/phpunit

---

# 10. Data Model Requirements (High Level)

## 10.1 Core Tables
- users
- roles
- permissions
- model_has_roles
- model_has_permissions

## 10.2 School Tables
- school_profiles
- academic_years
- semesters
- system_settings

## 10.3 Curriculum Tables
- curriculum_versions
- curriculum_rule_groups
- curriculum_rules
- assessment_components
- assessment_formulas
- report_templates
- report_template_sections
- teaching_device_schemas
- teaching_device_fields
- scheduling_configs
- scheduling_time_slots

## 10.4 System Tables
- audit_logs
- activity_logs
- published_versions

---

# 11. Entity Rules

## 11.1 User
- user dapat memiliki satu atau lebih role
- user memiliki status aktif/nonaktif

## 11.2 Curriculum Version
- hanya satu versi aktif untuk satu kategori tertentu dalam satu waktu
- versi published tidak boleh dihapus langsung jika sudah menjadi acuan aktif

## 11.3 Assessment Component
- bobot harus tervalidasi sesuai rule
- komponen terkait dengan versi kurikulum

## 11.4 Formula
- formula harus terkait dengan versi kurikulum atau rule set
- formula published harus immutable secara logis; jika diubah, buat versi baru

## 11.5 Report Template
- template memiliki section
- urutan section harus dapat diubah
- template published menjadi acuan aktif

## 11.6 Teaching Device Schema
- schema terdiri atas field-field dinamis
- field dapat aktif/nonaktif
- field dapat diwajibkan atau tidak

---

# 12. System Flows

## 12.1 Initial Setup Flow
```text
[Developer/Implementor]
    -> install aplikasi
    -> migrate database
    -> seed role & permission default
    -> seed template default
    -> create akun admin awal
    -> serahkan ke sekolah
##12.2 Admin Setup Flow
[Admin Sekolah]
    -> login
    -> lengkapi profil sekolah
    -> atur tahun ajaran aktif
    -> atur semester aktif
    -> tambah user internal
    -> assign role
12.3 Curriculum Configuration Flow
[Waka Kurikulum]
    -> buka modul kurikulum
    -> clone template default / buat versi baru
    -> edit rule administrasi
    -> edit komponen penilaian
    -> edit formula nilai
    -> edit template raport
    -> edit schema perangkat pembelajaran
    -> simpan sebagai draft
    -> preview
    -> publish
12.4 Publish Flow
[draft version]
    -> validasi sistem
    -> optional approval kepala sekolah
    -> publish
    -> system marks version as active
    -> old active version becomes archived / inactive
12.5 Audit Flow
[user action]
    -> request masuk
    -> authorized
    -> action executed
    -> audit log recorded
13. Validation Rules
13.1 General Validation
semua input wajib divalidasi di backend
validasi frontend hanya sebagai bantuan UX
13.2 Curriculum Version Validation
nama versi wajib
status harus valid
tanggal berlaku harus valid
13.3 Assessment Validation
nama komponen wajib
bobot numerik
urutan numerik
total bobot mengikuti kebijakan sistem
13.4 Formula Validation
formula harus valid structurally
formula harus bisa dipreview
formula tidak boleh publish jika invalid
13.5 Report Template Validation
minimal memiliki 1 section
urutan section harus unik
field mapping valid
13.6 Teaching Device Validation
field label wajib
field type wajib
opsi select/radio harus tervalidasi
14. UI/UX Guidelines for Developers
14.1 General Guidelines
gunakan layout admin yang konsisten
sidebar berdasarkan permission
form dibagi per section
gunakan validation message yang jelas
gunakan bahasa Indonesia pada label admin
14.2 Dynamic Config Screens

Layar konfigurasi dinamis harus memiliki:

daftar item
form edit
status draft/published
tombol preview
tombol publish
histori versi
14.3 Action Buttons

Standar tombol:

Simpan Draft
Preview
Publish
Archive
Kembali
Hapus
15. Error Handling Requirements
semua exception penting harus dicatat di log
user tidak boleh melihat stack trace
tampilkan pesan error yang aman dan jelas
aksi gagal harus mengembalikan state form sejauh mungkin
validasi harus ditampilkan per field
16. Testing Requirements
16.1 Minimum Test Scope
authentication
authorization
CRUD user
CRUD role
school settings
curriculum version flow
assessment component flow
formula publish flow
report template flow
audit log creation
16.2 Test Types
feature test
unit test untuk service penting
permission test
validation test
16.3 Suggested Coverage Priority
auth & permission
publish workflow
versioning
audit log
konfigurasi inti
17. Deployment Requirements
17.1 Environment Minimum
PHP 8.3
Composer
PostgreSQL / MySQL
Web server (Nginx/Apache)
Queue worker bila dibutuhkan
17.2 Demo Deployment

Untuk kebutuhan demo sekolah:

shared hosting kuat / VPS kecil
satu environment aplikasi
satu database
file storage lokal cukup untuk awal
17.3 Production Notes
gunakan HTTPS
setup backup database
setup queue worker
setup scheduler Laravel
18. Suggested Foldering / Architecture Notes

Developer disarankan memisahkan:

Controllers / Filament Resources
Services
Repositories (opsional)
Policies
DTO / Form Request
Models
Enums
Actions (opsional)
Recommendation

Business logic utama seperti:

publish version
clone template
activate curriculum
calculate formula preview
archive version

sebaiknya tidak ditaruh langsung di controller/resource, tetapi dipisah ke service/action class.

19. Initial Seed Requirements

Saat instalasi awal, sistem harus melakukan seed:

default roles
default permissions
akun admin awal
school settings placeholder
default curriculum template
default assessment components
default report template
default teaching device schema
default scheduling config
20. Acceptance Summary

Sistem dianggap memenuhi kebutuhan fase awal jika:

user dapat login dan dibatasi oleh role/permission
admin dapat mengelola user dan setting sekolah
waka kurikulum dapat membuat dan mengelola versi kurikulum
waka kurikulum dapat mengelola komponen penilaian
waka kurikulum dapat mengelola formula nilai
waka kurikulum dapat mengelola template raport
waka kurikulum dapat mengelola schema perangkat pembelajaran
seluruh perubahan penting mendukung draft dan publish
sistem mencatat audit log
sistem cukup stabil untuk digunakan sebagai demo/pilot di 1 sekolah
21. Future Extension Notes

Arsitektur fase ini harus memungkinkan pengembangan ke:

portal guru
input nilai
raport siswa
jadwal pelajaran penuh
pengawas ujian
AI assistant
multi-tenant SaaS
billing freemium
template marketplace
22. Final Technical Direction
Final Recommendation for Development

Untuk fase awal developer, sistem direkomendasikan dibangun dengan:

Laravel 12
Blade + Livewire
Filament Admin Panel
PostgreSQL
Spatie Permission
Spatie Activity Log
Reason

Karena stack ini:

cepat dibangun
stabil untuk admin system
cocok untuk demo ke sekolah
mudah dirawat
cukup fleksibel untuk sistem dinamis
memungkinkan migrasi ke fase lebih besar nantinya
END OF DOCUMENT

Kalau Anda mau, setelah ini saya bisa lanjutkan versi **lebih teknis lagi**, yaitu:
**SRS + ERD tabel + daftar endpoint/module + struktur folder Laravel** supaya langsung siap dikerjakan developer.
