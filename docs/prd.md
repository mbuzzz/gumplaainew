# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# Sistem Administrasi Kurikulum Sekolah Dinamis
## Single School Edition — Admin System First

---

# 1. Informasi Dokumen

## 1.1 Nama Produk
Sistem Administrasi Kurikulum Sekolah Dinamis

## 1.2 Jenis Dokumen
Product Requirements Document (PRD)

## 1.3 Versi Dokumen
Versi 1.0 — Draft Final

## 1.4 Status
Final Draft untuk perencanaan produk dan pengembangan awal

## 1.5 Tujuan Dokumen
Dokumen ini mendefinisikan visi produk, masalah yang diselesaikan, target pengguna, ruang lingkup fitur, kebutuhan inti, flow utama, dan prioritas implementasi untuk produk **Sistem Administrasi Kurikulum Sekolah Dinamis**.

Dokumen ini menjadi acuan untuk:
- product owner
- founder
- business analyst
- UI/UX designer
- developer
- implementor/demo team

---

# 2. Ringkasan Produk

## 2.1 Deskripsi Singkat
Produk ini adalah sistem berbasis web untuk membantu sekolah mengelola administrasi kurikulum secara fleksibel dan dinamis, terutama pada area yang sering berubah seperti:

- perangkat pembelajaran
- struktur penilaian
- rumus penilaian
- format raport
- pengaturan istilah administrasi
- struktur field administrasi
- konfigurasi jadwal akademik
- aturan administrasi kurikulum lainnya

Produk ini **tidak dibuat sebagai ERP sekolah penuh** pada tahap awal, tetapi sebagai **admin system khusus administrasi kurikulum** yang dapat dipresentasikan ke sekolah dan digunakan sebagai pilot/demo.

## 2.2 Posisi Produk
Produk ini diposisikan sebagai:

> **Sistem Administrasi Kurikulum Dinamis untuk Sekolah**

Bukan sekadar aplikasi akademik biasa, tetapi alat bantu yang memungkinkan sekolah menyesuaikan aturan administrasi kurikulum tanpa harus meminta developer mengubah kode setiap kali ada perubahan kebijakan.

---

# 3. Latar Belakang Masalah

## 3.1 Masalah Utama di Sekolah
Sekolah sering menghadapi kondisi berikut:

- perubahan kurikulum atau penyesuaian implementasi kurikulum
- perubahan format perangkat pembelajaran
- perubahan struktur penilaian
- perubahan nama komponen penilaian
- perubahan rumus nilai
- perubahan format raport
- perubahan kebutuhan administrasi dokumen
- perubahan pola jadwal akademik

## 3.2 Masalah pada Sistem yang Ada
Sebagian besar sistem akademik tradisional memiliki karakteristik:

- terlalu kaku
- banyak rule hardcoded
- tidak mudah disesuaikan oleh sekolah
- sangat bergantung pada developer
- perubahan kecil membutuhkan update sistem
- sulit melakukan versioning konfigurasi

## 3.3 Dampak ke Pengguna
- waka kurikulum kesulitan menyesuaikan administrasi
- guru harus beradaptasi dengan sistem yang tidak fleksibel
- sekolah lambat merespons perubahan kebijakan
- biaya dan waktu perubahan menjadi tinggi

---

# 4. Visi Produk

Membangun sistem administrasi kurikulum yang:

- fleksibel
- dinamis
- mudah dikonfigurasi
- berbasis template
- memiliki versioning
- aman untuk perubahan bertahap
- dapat dikelola oleh pihak sekolah, khususnya waka kurikulum

---

# 5. Tujuan Produk

## 5.1 Tujuan Utama
Menyediakan panel admin yang memungkinkan sekolah mengelola administrasi kurikulum secara mandiri tanpa ketergantungan penuh kepada developer.

## 5.2 Tujuan Khusus
- mempermudah sekolah mengelola aturan administrasi kurikulum
- menyediakan template default yang siap digunakan
- memungkinkan waka kurikulum mengubah rule administrasi
- mendukung draft, preview, publish, dan archive
- mendukung versioning konfigurasi
- mempercepat implementasi awal untuk demo dan pilot

---

# 6. Sasaran Implementasi Tahap Awal

## 6.1 Fokus Tahap Ini
Tahap awal fokus pada:

- admin system
- single school
- Laravel-based
- demo-ready
- dynamic configuration

## 6.2 Target Hasil Tahap Awal
- dapat dipresentasikan ke sekolah
- dapat dipakai sebagai pilot 1 sekolah
- dapat menunjukkan value utama produk
- dapat digunakan untuk validasi kebutuhan real dari sekolah

---

# 7. Target Pengguna

## 7.1 Pengguna Utama
### Waka Kurikulum
Pengguna inti yang akan:
- mengatur rule kurikulum
- menyesuaikan format administrasi
- mengatur komponen penilaian
- mengatur template raport
- mengatur schema perangkat pembelajaran
- mengatur konfigurasi akademik tertentu

## 7.2 Pengguna Pendukung
### Admin Sekolah
- mengelola user
- mengelola role
- mengelola setting sekolah
- membantu administrasi sistem

### Kepala Sekolah
- memonitor perubahan
- melihat konfigurasi aktif
- melakukan approval tertentu jika dibutuhkan

### Developer / Implementor
- setup awal
- seeding template default
- pendampingan implementasi awal

---

# 8. User Persona

## 8.1 Persona 1 — Waka Kurikulum
**Profil**
- memahami administrasi kurikulum
- bukan programmer
- terbiasa bekerja dengan dokumen dan aturan akademik
- membutuhkan sistem yang mudah diubah

**Pain Points**
- format administrasi sering berubah
- sistem lama kaku
- harus menunggu developer untuk perubahan

**Goals**
- bisa menyesuaikan administrasi sendiri
- bisa melihat preview sebelum dipakai
- bisa membuat versi baru tanpa merusak sistem aktif

## 8.2 Persona 2 — Admin Sekolah
**Profil**
- operator sekolah / admin internal
- mengelola data user dan setting umum

**Goals**
- user management mudah
- role dan akses jelas
- setting sekolah terkelola rapi

## 8.3 Persona 3 — Kepala Sekolah
**Profil**
- pengambil keputusan
- tidak terlibat teknis detail

**Goals**
- melihat sistem yang tertata
- memastikan administrasi sekolah terkendali
- mengetahui perubahan yang dilakukan

---

# 9. Nilai Jual Produk

## 9.1 Value Proposition
Produk ini menawarkan:

- sistem yang menyesuaikan sekolah
- bukan sekolah yang dipaksa menyesuaikan sistem
- administrasi kurikulum yang fleksibel
- template yang siap pakai
- perubahan aman karena terversi
- lebih mudah diimplementasikan dibanding sistem ERP penuh

## 9.2 Diferensiasi
Dibanding aplikasi akademik biasa, produk ini unggul pada:

- dynamic configuration
- versioning
- template-based administration
- admin-driven rule management
- fokus pada masalah nyata kurikulum

---

# 10. Ruang Lingkup Produk

## 10.1 In Scope (Phase 1)
Produk tahap awal mencakup:

1. Authentication
2. User management
3. Role & permission management
4. School profile & settings
5. Academic year & semester management
6. Curriculum version management
7. Dynamic administration rule management
8. Assessment component management
9. Formula / scoring rule management
10. Report template management
11. Teaching device schema management
12. Scheduling configuration management
13. Draft / publish / archive workflow
14. Audit log
15. Admin dashboard

## 10.2 Out of Scope (Belum Masuk Tahap Ini)
- portal guru
- portal siswa
- portal orang tua
- input nilai harian penuh
- rapor siswa final operasional
- AI assistant
- billing/subscription
- SaaS multi-school
- marketplace template
- mobile app
- integrasi pihak ketiga

---

# 11. Prinsip Produk

## 11.1 Prinsip Utama
> Developer membangun engine, sekolah mengelola rule.

## 11.2 Prinsip Desain
- konfigurasi adalah data, bukan hardcode
- perubahan harus bisa dikelola
- versi aktif tidak boleh langsung dirusak
- sistem harus mudah didemokan
- pengalaman admin harus sederhana
- fondasi harus siap dikembangkan

---

# 12. Fitur Utama Produk

---

## 12.1 Authentication
### Tujuan
Mengamankan akses ke panel admin.

### Fitur
- login
- logout
- reset password
- proteksi halaman admin

---

## 12.2 User Management
### Tujuan
Mengelola akun pengguna internal sekolah.

### Fitur
- tambah user
- edit user
- hapus/nonaktifkan user
- upload avatar
- set role
- reset password

---

## 12.3 Role & Permission Management
### Tujuan
Mengatur hak akses berdasarkan peran.

### Fitur
- role default
- custom role
- assign permission
- pembatasan akses menu dan aksi

---

## 12.4 School Profile & Settings
### Tujuan
Mengelola identitas sekolah dan pengaturan global.

### Fitur
- profil sekolah
- logo
- alamat
- kontak
- kepala sekolah
- waka kurikulum
- format tanggal
- prefix dokumen
- pengaturan umum sistem

---

## 12.5 Academic Year & Semester Management
### Tujuan
Menentukan periode akademik aktif.

### Fitur
- CRUD tahun ajaran
- CRUD semester
- set aktif/nonaktif

---

## 12.6 Curriculum Version Management
### Tujuan
Mengelola versi kurikulum dan konfigurasi administrasi.

### Fitur
- buat versi baru
- clone dari template
- status draft/published/archived
- set kurikulum aktif
- catatan perubahan

---

## 12.7 Dynamic Administration Rule Management
### Tujuan
Menyimpan dan mengelola rule administrasi secara dinamis.

### Fitur
- kelompok rule
- rule key/value
- rule aktif/nonaktif
- urutan rule
- pengelompokan rule per kategori

### Contoh Rule
- istilah yang dipakai
- field wajib
- urutan dokumen
- status section
- label komponen

---

## 12.8 Assessment Component Management
### Tujuan
Mengelola struktur komponen penilaian.

### Fitur
- tambah komponen
- ubah nama komponen
- atur bobot
- atur urutan
- aktif/nonaktif komponen

### Contoh
- Tugas
- Asesmen Harian
- PTS
- PAS
- Projek

---

## 12.9 Formula / Scoring Rule Management
### Tujuan
Mengelola rumus perhitungan nilai.

### Fitur
- formula berbasis komponen
- formula draft
- preview formula
- publish formula
- versioning formula

---

## 12.10 Report Template Management
### Tujuan
Mengelola format raport secara dinamis.

### Fitur
- tambah template raport
- tambah section
- atur urutan section
- aktif/nonaktif section
- atur field per section
- preview template
- publish template

---

## 12.11 Teaching Device Schema Management
### Tujuan
Mengelola struktur perangkat pembelajaran.

### Fitur
- tambah schema
- tambah field
- ubah label
- ubah tipe field
- atur field wajib/tidak
- aktif/nonaktif field
- urutan field

---

## 12.12 Scheduling Configuration Management
### Tujuan
Mengelola konfigurasi dasar jadwal akademik.

### Fitur
- hari aktif sekolah
- slot waktu
- jam pelajaran
- constraint dasar
- kategori sesi

---

## 12.13 Draft / Publish / Archive Workflow
### Tujuan
Menjaga perubahan tetap aman dan terversi.

### Fitur
- simpan draft
- preview sebelum publish
- publish versi aktif
- archive versi lama
- histori publish

---

## 12.14 Audit Log
### Tujuan
Mencatat perubahan penting.

### Fitur
- log user action
- log perubahan konfigurasi
- filter berdasarkan modul
- siapa melakukan apa dan kapan

---

## 12.15 Admin Dashboard
### Tujuan
Memberikan ringkasan informasi penting.

### Fitur
- ringkasan user
- ringkasan role
- kurikulum aktif
- draft pending
- perubahan terakhir
- aktivitas terakhir

---

# 13. Prioritas Fitur

## 13.1 Prioritas Must Have
- authentication
- user management
- role & permission
- school settings
- academic year & semester
- curriculum version
- dynamic administration rule
- assessment components
- formula management
- report template
- teaching device schema
- draft/publish/archive
- audit log
- dashboard

## 13.2 Prioritas Nice to Have
- approval kepala sekolah
- preview lebih visual
- export konfigurasi
- import template

## 13.3 Prioritas Future
- AI assistant
- portal guru
- modul input nilai
- rapor final operasional
- SaaS multi-school

---

# 14. Alur Produk Utama

## 14.1 Setup Awal Sistem
1. Developer menginstal sistem
2. Developer menjalankan migration dan seeder
3. Template default dimasukkan
4. Admin sekolah login pertama
5. Admin melengkapi profil sekolah
6. Admin menambahkan user internal
7. Waka kurikulum mulai meninjau template

## 14.2 Flow Konfigurasi Kurikulum
1. Waka kurikulum membuka modul kurikulum
2. Memilih template default / clone versi
3. Mengubah rule administrasi
4. Mengubah komponen penilaian
5. Mengubah formula nilai
6. Mengubah template raport
7. Mengubah schema perangkat pembelajaran
8. Menyimpan draft
9. Melihat preview
10. Publish versi aktif

## 14.3 Flow Perubahan Aman
1. User mengedit draft
2. Sistem memisahkan draft dari versi aktif
3. User preview perubahan
4. User publish
5. Sistem menandai versi baru aktif
6. Versi lama menjadi archived/inactive

---

# 15. User Journey Singkat

## 15.1 Admin Sekolah
- login
- isi profil sekolah
- buat user
- set role
- cek dashboard

## 15.2 Waka Kurikulum
- login
- buka kurikulum aktif
- edit konfigurasi
- simpan draft
- preview
- publish

## 15.3 Kepala Sekolah
- login
- lihat dashboard
- lihat konfigurasi aktif
- lihat audit perubahan

---

# 16. Kebutuhan UX/UI

## 16.1 Prinsip UI
- sederhana
- profesional
- mudah dipahami non-teknis
- tidak terlalu banyak istilah teknis
- fokus admin productivity

## 16.2 Prinsip Navigasi
Sidebar harus jelas dan rapi, minimal berisi:
- Dashboard
- User Management
- Roles & Permissions
- School Settings
- Academic Period
- Curriculum Versions
- Administration Rules
- Assessment Components
- Formula Management
- Report Templates
- Teaching Device Schemas
- Scheduling Config
- Audit Log

## 16.3 Pola Interaksi
Tiap modul konfigurasi utama sebaiknya punya:
- list view
- form edit
- status versi
- preview
- tombol simpan draft
- tombol publish
- histori perubahan

---

# 17. Metrik Keberhasilan Produk

## 17.1 Success Metrics Tahap Demo/Pilot
- sistem dapat diinstal dan dijalankan dengan stabil
- user admin dapat login dan menggunakan dashboard
- waka kurikulum dapat mengubah minimal 3 area dinamis
- versi draft dan publish dapat berjalan
- audit log tercatat
- demo ke sekolah dapat menunjukkan value utama

## 17.2 Indikator Validasi Produk
- sekolah memahami manfaat produk
- sekolah melihat fleksibilitas sistem
- sekolah tertarik mencoba pilot/demo
- ada feedback nyata untuk iterasi berikutnya

---

# 18. Risiko Produk

## 18.1 Risiko Fungsional
- sistem terlalu kompleks untuk demo awal
- terlalu banyak fitur sehingga implementasi lambat
- user sekolah bingung jika UI terlalu teknis

## 18.2 Risiko Teknis
- logic versioning tidak dirancang baik
- publish flow menimpa data aktif
- audit log tidak lengkap
- struktur dinamis terlalu longgar tanpa validasi

## 18.3 Mitigasi
- fokus admin system dulu
- gunakan template default
- buat flow draft/publish yang jelas
- validasi backend ketat
- UI sederhana dan bertahap

---

# 19. Asumsi Produk

- sistem hanya dipakai oleh 1 sekolah pada fase awal
- implementasi awal bertujuan untuk demo/pilot
- pengguna inti adalah admin sekolah dan waka kurikulum
- data dinamis masih fokus pada konfigurasi, belum operasional penuh untuk seluruh guru
- developer menyiapkan engine dan template, sekolah menyesuaikan rule

---

# 20. Strategi Rilis

## 20.1 Tahap 1 — Internal Build
- setup arsitektur Laravel
- bangun modul admin dasar
- bangun modul dinamis inti
- siapkan template default

## 20.2 Tahap 2 — Demo Ready
- rapikan dashboard
- rapikan flow draft/publish
- siapkan data dummy
- siapkan akun demo

## 20.3 Tahap 3 — Pilot 1 Sekolah
- implementasi ke 1 sekolah
- kumpulkan feedback
- perbaiki flow dan UX
- tentukan modul lanjutan

---

# 21. Rekomendasi Teknologi

## 21.1 Stack Utama
- Laravel 12
- PHP 8.3
- PostgreSQL
- Blade
- Livewire
- Alpine.js
- Filament Admin Panel

## 21.2 Package yang Disarankan
- spatie/laravel-permission
- spatie/laravel-activitylog
- spatie/laravel-medialibrary (opsional)
- maatwebsite/excel (opsional untuk fase lanjut)

## 21.3 Alasan Pemilihan
- cepat untuk admin system
- stabil untuk demo
- cocok untuk CRUD + configurator
- mudah dibangun bertahap
- cocok untuk kebutuhan sekolah tahap awal

---

# 22. Roadmap Produk

## Phase 1 — Admin System Foundation
- auth
- user management
- role & permission
- school settings
- academic year & semester
- curriculum version
- rule management
- assessment component
- formula management
- report template
- teaching schema
- audit log

## Phase 2 — Operational Extension
- input data operasional guru
- penggunaan konfigurasi oleh guru
- modul jadwal lebih lanjut
- raport operasional

## Phase 3 — Intelligent & Scale
- AI assistant
- template import/export
- approval workflow lebih lengkap
- multi-school / SaaS
- freemium model

---

# 23. Ringkasan Akhir

Produk ini dirancang untuk menyelesaikan masalah nyata sekolah terkait perubahan administrasi kurikulum.

Fokus tahap awal:
- bukan ERP penuh
- bukan SaaS dulu
- bukan portal publik dulu

Fokusnya adalah:
> **membangun admin system dinamis untuk 1 sekolah yang bisa didemokan, dipilotkan, dan menjadi fondasi produk yang lebih besar**

Keberhasilan tahap ini diukur bukan dari banyaknya fitur, tetapi dari:
- kemampuan sistem menunjukkan fleksibilitas
- kemudahan demo ke sekolah
- kemampuan waka kurikulum mengubah rule tanpa bantuan developer
- kesiapan produk untuk validasi lapangan

---

# 24. Penutup

PRD ini menjadi dasar untuk:
- pembuatan SRS teknis
- pembuatan ERD/database schema
- perancangan UI/UX admin panel
- implementasi Laravel project
- demo dan pitching ke sekolah

---
