# 🎨 UI/UX Implementation Plan & Reference — Gumpla School Management System

## 1. Visi & Filosofi Desain: "Mecha / Gundam Inspired UI"
Sistem aplikasi Gumpla mengadopsi estetika **"Mecha UI" (terinspirasi dari palet dan presisi RX-78-2 Gundam)**. Desain ini merepresentasikan sistem informasi yang tangguh (*robust*), presisi tinggi, dan sangat mekanikal secara visual. Kami dengan tegas **menghindari glassmorphism** yang penuh efek *blur* transparan. 

### Prinsip Utama Mecha UI:
- **Sharp, Solid & Armor Plate**: Segala komponen memiliki bentuk geometris yang tegas. Elemen disusun layaknya plat baja berlapis. Dilarang keras menggunakan transparansi abu-abu. Bayangan yang dipakai adalah bayangan solid/tajam (*hard/brutalist shadows*) menyerupai *panel lining* robot, bukan bayangan kabur yang lembut.
- **High Contrast & Structural Blueprint (Bento UI)**: Tata letak dikosipi menjadi kompartemen kaku layaknya instrumen dashboard mesin canggih (kompartementalisasi kotak Bento). Ruang kosong (*whitespace*) harus tegas sebagai pemisah fungsi.
- **Industrial Functionality**: Setiap warna, garis ketebalan panel, dan tipografi tidak ditujukan untuk sekedar "tampil cantik", melainkan memiliki hirarki fungsionalitas dan sinyal indikator yang pasti.

---

## 2. Design Tokens: The "Gundam" Color Palette & System

### 2.1 The RX-78-2 Exact Color Palette
Kita menggunakan palet warna primer yang presisi merefleksikan skema klasik mecha untuk mempermudah identifikasi fungsi saat dipakai staf tata usaha:

* **Primary Blue (Armor Blue): `blue-700` (`#1d4ed8`) & `blue-800` (`#1e40af`)** 
  - *Fungsi*: Warna navigasi sentral, tombol CTA utama (Tambah Siswa, Simpan Jadwal), link aktif, dan garis pembatas tebal (*highlight bar*) pada tab aktif. Representasi dari kestabilan sistem inti.
* **Accent Red (Thruster Red): `red-600` (`#dc2626`)** 
  - *Fungsi*: Khusus aksentuasi tombol destruktif (Force Delete), peringatan merah sistem, Error badge, dan garis merah pada status SP/tunggakan administrasi. Harus digunakan *secara pelit* dan taktis (hanya untuk bahaya darurat).
* **Highlight Yellow (V-Fin / Eyes): `amber-400` (`#fbbf24`)** 
  - *Fungsi*: Penanda interaksi aktif (*focus outline*), peringatan sedang (Warning), data *Pending verification*, atau notifikasi pemberitahuan. Melambangkan lampu sensor penyala perhatian dengan visibilitas sempurna di atas latar gelap.
* **Inner Frame (Gunmetal / Mech Joints): `slate-900` (`#0f172a`) & `slate-800` (`#1e293b`)** 
  - *Fungsi*: Latar belakang pilar utama (Panel Sidebar Admin), warna teks Heading/General body, *borders* elemen yang dinamis, dan warna tombol *secondary*.
* **Base Armor (Mecha White): `bg-white` (`#ffffff`) & `slate-50` (`#f8fafc`)** 
  - *Fungsi*: Dasar kanvas belakang seluruh web apps memakai `slate-50`. Base komponen panel interaktif, card, kotak form memakai murni putih tanpa efek pudar (*opacity 100%*). Letaknya selalu menumpuk di atas landasan base abu.
* **Sensors (Camera Green): `emerald-500` (`#10b981`)**
  - *Fungsi*: Khusus menandakan status valid, kelulusan test, kehadiran siswa ("Masuk"), dan indikasi tersinkronisasi.

### 2.2 Typography (Technical & Sharp)
- **Primary Font**: `Inter` atau `Plus Jakarta Sans`. Mengukuhkan bentuk huruf padat dan modern untuk nama murid serta alamat dan deskripsi panjang.
- **Mono Font**: `JetBrains Mono` atau `Fira Code`. *Diwajibkan mutlak penggunaannya* untuk menujukkan unsur teknis/angka. Diaplikasikan pada: Nomor Induk (NISN), Kode Tagihan Pembayaran, Token Ujian, Jam Pelajaran, dan UI Log System Assistant AL.
- **Typography Behavior**:
  - `Display / Header`: Sangat tebal (Font-weight: 800 *ExtraBold*), dengan jarak huruf sangat rapat (*tight tracking*) mirip tipografi cetakan industri pada bodi robot.
  - `Badges & Micro-Labels`: Huruf kapitel keras (`uppercase`), ukuran sekecil `11px`, dan diekstensikan dengan spasi renggang (`tracking-widest`).

### 2.3 Geometry & Panel Outlines
- **Border Radius Kasar & Kaku**: Menggunakan tepi yang kaku dan mekanis. Ubah radus pada tombol agar tak terlalu membulat. Form form mengaplikasikan `rounded-sm` (radius 2px-4px). Tabel dan Dashboard Panel diset `rounded-md` atau `rounded-lg`.
- **Heavy Borders**: Elemen dipisahkan bukan oleh *shadow* melaikan oleh garis (*panel lining*). Gunakan `border-2 border-slate-300` sebagai *outline* panel normal. Untuk baris panel terpilih terapkan border aksent warna: `border-l-4 border-l-blue-700`.
- **Brutalist / Flat Shadows**: Singkirkan *soft-shadow*. Bayangan Card diubah ke versi "Elevasi Solid 3D". Pada Tailwind: `shadow-[4px_4px_0px_0px_rgba(15,23,42,1)]` (*bayangan gunmetal tebal yang tak memudar tebingnya*).

---

## 3. Responsive Panel Guidelines (Omni-channel Cockpit)

Penerapan Mecha UI memastkan kokpit pengguna (staf & guru) tetap *usable* ketika layar menyusut ke gadget terkecil.

### 📱 3.1 Resolusi Mobile (< 640px)
- **Mobile Navigation**: Bottom Tab bar kokoh memanjang berwarna solid `slate-900` dengan antarmuka ikon teknis keputihan. Saklar menu aktif diindikasikan dengan garis potong pipih `border-t-2 border-amber-400`.
- **Tactile Touch Targets**: Area klik minimum menekan layar (tombol/kotak absensi) dipatok berukuran balok tegas `48x48px` untuk kemudahan tap ibu jari tanpa meleset.
- **Data Fallback**: Tabel lenyap. Baris diganti dengan "Kartu Saklar", seperti kotak-kotak bertumpuk berisi detail yang langsung disanding dengan tombol aksi sebelah kanan formasi card.

### 💊 3.2 Resolusi Tablet (640px - 1024px)
- **Grid Layout**: Konfigurasikan layar ke modul 2-kolom membedah vertikal. Form input di sisi kanan layar sejajar membalas ringkasan instruksi/data pokok di sisi layar kiri.
- **Side Panel Sidebar**: Menyusut menjadi *Mini-Sidebar* warna arang. Apabila kursor *hover*, kotak biru meletup ke samping memunculkan tip dari simbol *tools*.
- **Dialog Pop-ups (Bottom Sheets)**: Tampilan modal tidak mengambang abu-abu, pop-up dialog menembak mutlak dari dasar frame bawah ke atas, rata kiri dan kanan (menghindari penutupan pandangan ke luar pinggiran layar). 

### 💻 3.3 Resolusi Desktop (> 1024px)
- **Visual Station Density (Bento Grid)**: Tampilan Master di mana grid tersusun solid. Peringkasan statistik dan Widget tidak memakai pie chart transparan melainkan panel grafik *Progress Bar* balok-balok kokoh berwarna *Gundam Blue* murni & *Sensor Emerald*.
- **Perintah Manual Mutlak (Keyboard Shortcuts)**: Selesaikan pekerjaan tata usaha 80% tanpa mouse. Setiap menu wajib memiliki indeks tab ketat, contoh dukungan instan penekanan kombinasi `CTRL+K` membuka Terminal pencarian data NISN siswa.

---

## 4. Spesifikasi Standar Komponen UI 

Pembedahan instruksi koding UI Frontend vs Backend Panel:

### 4.1 Interface Backend Admin (Tautan Filament PHP)
- Modifikasi internal *Custom Theme* Filament dengan palet mutlaknya: Di-override pada setingan Laravel providernya menjadi *Primary color = RX-78 Blue*.
- Filament Panel Radius dikembalikan ke `rounded-sm` atau dibiarkan tajam (persegi) agar tak meleset dari gaya kompartemen industri Mecha.

### 4.2 Web Portal & Frontend (Inertia + Vue JS / Blade Directives)
- **`BentoPanel Component`**: Mempunyai default tag `<div class="bg-white border-2 border-slate-900 rounded-md shadow-[4px_4px_0px_0px_rgba(15,23,42,1)]">`.
- **`Input & Select Menu`**: Mode diam netral berupa form kotak warna `bg-slate-50 border border-slate-400`. Mode ketik/focus (*active input*): latar memutih sekejap layar seketika dipalut cincin garis bidik (`ring-0 border-2 border-blue-700`).
- **`Primary Button CTA`**: Struktur utilitas `<button class="bg-blue-700 text-white font-bold uppercase tracking-wider px-6 py-2 border-2 border-blue-900 active:translate-y-[2px] hover:bg-slate-900">`. Perpindahan warna *hover* yang drastis ekstrim, bukan warna *opacity 80%*.
- **`Status Indicator Badge`**: Bentuk badge tidak pil lonjong melainkan `<span class="px-2 py-1 bg-amber-100 border border-amber-400 text-amber-900 text-xs font-mono uppercase">` 

---

## 5. Sinkronisasi Mikro-interaksi UX ("The Pilot Feedback")

### 5.1 Snappy & Robotic Animations
- Tinggalkan pergerakan elastis transisi halus nan manja bagai pantulan jeli (*elastic bounce*). Sistem manajemen sekolah membutuhkan sentuhan *click and execute* cepat dan presisi. 
- Standar konfigurasi kurva pergerakan (*easing*) menggunakan kecepatan tajam dan linier: `duration-100 ease-in`. 
- Saat *checkbox* ditekan, ikon checkmark muncul meledak tiba-tiba (fade-in tanpa jeda scale). Tombol yang ditekan langsung mengalami elevasi mundur ke sumbu Y sejauh `-2px` untuk pertanda benturan mekanis.

### 5.2 Terminal-grade Loading & Scanning States
- Membuang efek Spinner (roda pemutar melingkar). Status antrian Data Fetch API diwakili oleh "Scanning Bar" linier horizontal tajam, persis seperti loader indikator memori yang merambat lurus secara progresif.
- **In-line Form Error**: Input pendaftaran PPDB yang salah tidak melempar global dialog box. Secara instingtif (*Immediate warning*) meledakan notifikasi tipografi merah tebal seketika murni hanya menempel telak 1px di telapak input kolom terkait (seperti sistem sensor instrumen pendeteksi kerusakan).

### 5.3 Empty Protocol
- Halaman tanpa record tabel dilarang kosong putih. Diubah desainnya bagai console mode kosong berlambangkan grafis vektor 1 arah monoton arang dan font mono: `[ ! ] NO DATA RECORD DETECTED DI REPOSITORY.`. Disertai tombol *RX-78 Blue* memancing penyisipan data seketika.

---

## 6. Skenario Khusus Sistem Eksekusi Modul Gumpla

Bagaimana implementasi konvensi ini direalisasikan di Modul utama sistem aplikasi sekolah kita:
1. **PPDB / Penerimaan Siswa Baru**: Prosedur form diubah menjadi *Linear Stepper Wizard*. Progress pendaftaran diukur lewat bentangan kabel lurus dengan node-node kotak persinggahan (bukan lingkaran bulet memudar). Angka langkah-langkah wajib memakai `JetBrains Mono`. Node dilewati warnanya menyorot solid biru baja, tertinggal di belakang sisanya arang pekat.
2. **AI Assistant Intergration (Tanya AI)**: Terminal interaksi dipatok rapi kotak, menolak elemen buih melayang obrolan (*chat bubble whatsapp-style*). Layar interface mengemulasi log pemograman kotak-kotak persergi vertikal perbincangan. Blok kode log (bila merender output analisis angka absensi) diwarna balok abu memanjang rata-tepi batas lebar container kolom obrolan layar monitor secara mutlak.
3. **Pencatatan Kehadiran (Quick Attendance Panel)**: Dirancang paling fungsional dan taktis dari segenap bagian app. Saklar berbentuk susunan kubus Toggle. Tekan foto siswa bergambar pas foto kotak langsung bersuara klik merubah state Hijau *Emerald* masuk murni atau Merah merona `Thruster Red`. Menghindari guru untuk scrolling layar panjang dan menu *Dropdown* menjemukan yang sangat *lelet* digunakan dalam intensitas mobilitas rotasi harian kelas.
4. **Schedule Builder Modul**: Grid jadwal kalender dibentuk secara rigid (kisi kotak berpetak 1px arang pekat) dengan dukungan interaksi tempel drag mekanis mengerat (*snap-to-edge*), tidak diizinkan elemen mengambang lepas bebas tumpang tindih dari kolom barisan dan sel durasinya.

---

## Catatan Regulasi Pengembang:
*Blueprint* Desain "Mecha / Gundam Colorway" *Solid Bento Pattern* ini disahkan sekuat regulasi (*Single source of truth*). Panduan harus diresapi mutlak oleh front-end tim ke dalam rancangan `<template>` Vue, render sintaks dasar di file `.blade.php`, dan restrukturisasi *override custom stylesheet* pada Dashboard Panel Admin. Dilarang merubah utilitas di luar cetak biru sistem.
