---
title: "Aplikasi-HRD-MKT"
tags:
  - project
  - auto-brain
  - status/in-progress
status: in-progress
created: 2026-11-30
last_updated: 2026-11-30 03:10:00
tech_stack:
  - "[[Laravel 11]]"
  - "[[PHP 8.3]]"
  - "[[Bootstrap 5]]"
  - "[[MySQL]]"
  - "[[face-api.js]]"
  - "[[SweetAlert2]]"
skills: []
---

# [[Aplikasi HRD Ujikom]] Brain & Documentation

> [!INFO] Project Summary
> Sistem Informasi HRD berbasis Laravel 11 untuk pengelolaan pegawai, jabatan, absensi (termasuk absensi pengenalan wajah), cuti, izin sakit, berkas, rekrutmen, penggajian, dan pelaporan PDF/Excel.

## 🧭 System Overview & Architecture
- **Type**: Web Application (Laravel 11 MVC + Blade + REST API via Sanctum)
- **Core Components**:
  - `[[Absensi Wajah (Face Recognition)]]`: `WelcomeController` + `user/absensi/index.blade.php` menggunakan `@vladmandic/face-api` di browser dan verifikasi jarak Euclidean 128-dimensi di server PHP.
  - `[[Manajemen Pegawai & Jabatan]]`: `PegawaiController`, `JabatanController`, `BerkasController`, `RekrutmenController`.
  - `[[Penggajian & Cuti]]`: `PenggajianController`, `CutisController`, `LaporanController`.
- **Key Relationships & Flow**: Pegawai login ke portal user, mendaftarkan wajah (`POST /user/absensi/face-register`), lalu melakukan Absen Masuk (`POST /user/absensi`) dan Absen Pulang (`PUT /user/absensi/{id}`) dengan verifikasi biometrik wajah dan penyimpanan foto bukti.

## 🛠️ Tech Stack & Dependencies
- **Core**: [[Laravel 11]], [[PHP 8.3]], [[MySQL]], [[Vite]]
- **Libraries & Tools**: [[Bootstrap 5]], [[@vladmandic/face-api]], [[SweetAlert2]], [[Laravel DomPDF]], [[Maatwebsite Excel]], [[Laravel Sanctum]], [[Laravel Socialite]]

## 🧠 Custom Agent Skills & Tools
- Belum ada custom skill lokal di workspace ini.

## 🔬 Research, Reports & Knowledge Base
- Belum ada dokumen riset terpisah di `docs/`.

## 📁 Directory Structure
```text
aplikasi-hrd-ujikom-fix-2/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── database/migrations/
├── public/uploads/
├── resources/views/
│   ├── admin/
│   └── user/
└── routes/
```

## ✅ Completed Features & Work Log
- **[2026-11-30] [[Pembaruan README.md Proyek]]**: Mengganti template README bawaan Laravel pada `README.md` dengan dokumentasi lengkap `Aplikasi-HRD-MKT` (fitur Portal Admin & Portal Pegawai, tech stack, prasyarat, panduan instalasi, catatan HTTPS kamera/GPS, dan struktur direktori).
- **[2026-11-30] [[Persiapan Push GitHub & .gitignore]]**: Menambahkan `/public/uploads/` ke `.gitignore` agar file unggahan uji coba (foto wajah, absensi, profil) tidak ikut ter-commit, serta mempersiapkan commit lokal untuk push ke repository GitHub baru.
- **[2026-11-30] [[Rebranding ke Aplikasi-HRD-MKT]]**: Mengubah nama proyek menjadi `Aplikasi-HRD-MKT` pada `.env`, `config/app.php`, judul halaman (`template.blade.php`, `templateHome.blade.php`, `user/template.blade.php`, `auth/login.blade.php`, `welcome.blade.php`), sidebar & navbar Admin/User, serta footer.
- **[2026-11-30] [[Slim Docked Sidebar Portal User]]**: Merampingkan sidebar User menjadi `215px` menempel rapi di sisi kiri (menghapus `ms-4 my-3` di `include/user/sidebar.blade.php`), menyesuaikan `.main-content` `margin-left: 215px`, serta memperbaiki `width` & `padding` `.nav-link` di `public/user/assets/css/skeuomorphism-theme.css` agar pill aktif tidak melebar keluar batas sidebar.
- **[2026-11-30] [[Optimasi Responsive Mobile-First Portal User]]**: Menambahkan Bottom Navigation Bar neumorphic (`.user-bottom-nav`) di `include/user/sidebar.blade.php` & `public/user/assets/css/skeuomorphism-theme.css`, header ringkas di `include/user/navbar.blade.php`, target sentuh minimal 44px & nonaktifkan 3D hover tilt pada layar sentuh (`@media (hover: none)`), kalender fixed-layout + modal detail tanggal di `user/dashboard/index.blade.php`, rasio kamera 3/4 di HP pada `user/absensi/index.blade.php`, serta tampilan Mobile Card List di `user/penggajian/index.blade.php`, `user/cuti/index.blade.php`, dan grid 2-kolom di `user/profile/index.blade.php`.
- **[2026-11-30] [[Interaktivitas & Animasi Micro-Interactions Portal User]]**: Menambahkan card hover lift, tactile button press (`scale(0.985)` + inset shadow), efek 3D tilt ringan (`.tilt-card`) di `layouts/user/template.blade.php`, staggered entrance & skeleton shimmer (`.skeuo-skeleton`) di `public/user/assets/css/skeuomorphism-theme.css`, count-up KPI + kalender klik-tanggal di `user/dashboard/index.blade.php`, animasi garis pemindai & pulse status di `user/absensi/index.blade.php`, serta modal Detail Slip Gaji di `user/penggajian/index.blade.php`.
- **[2026-11-30] [[Redesign Portal User / Pegawai Neo-Skeuomorphism]]**: Membuat `public/user/assets/css/skeuomorphism-theme.css` (latar `#eef2f7`, kartu porselen timbul, sidebar gelap anodized, tombol bevel, input cekung), menghapus banner biru & memperbaiki footer overlap (`include/user/footer.blade.php` + `layouts/user/template.blade.php`), memperbarui `include/user/navbar.blade.php` dengan jam live, mendesain ulang `user/dashboard/index.blade.php` (3 KPI mini-cards, welcome card terang + tombol Absen Wajah Sekarang, kalender terang), serta merapikan `user/penggajian/index.blade.php` (format Rupiah + empty-state) dan `user/cuti/index.blade.php` (badge status + empty-state).
- **[2026-11-30] [[Redesign Dashboard Admin Neo-Skeuomorphism]]**: Memperbarui `HomeController.php` dengan KPI real-time (`$totalPegawai`, `$hadirHariIni`, `$cutiPending`, `$izinSakitHariIni`), menambahkan breadcrumb + jam live di `include/admin/header.blade.php`, serta mendesain ulang `layouts/admin/templateHome.blade.php` (Welcome Banner dengan Quick Actions, 4 KPI cards dengan `.kpi-icon-well`, Doughnut Chart `cutout: '72%'` + total tengah + legend pill persentase untuk status absensi, Smooth Area Line Chart dengan gradient fill + badge YoY untuk tren tahunan, bingkai cekung `.skeuo-chart-well`, dan custom glass tooltip).
- **[2026-11-30] [[Tema Admin Neo-Skeuomorphism]]**: Membuat `public/admin/assets/css/skeuomorphism-theme.css` dan menautkannya di `layouts/admin/template.blade.php` serta `layouts/admin/templateHome.blade.php` (untuk Dashboard), membersihkan style inline lama di `include/admin/sidebar.blade.php`, serta menyelaraskan styling global Breadcrumb/Page Header, kontrol DataTables (entries, search, info, pagination), dan kontras teks `tbody tr td`.
- **[2026-11-30] [[Edit Profil Pegawai & Log Aktivitas Admin]]**: Menambahkan kolom `users.profile_photo` (terpisah dari `face_photo` absensi) dan tabel `activity_logs` (`ActivityLog`), halaman edit profil di `UserProfileController` & `user/profile/index.blade.php`, serta menu sidebar **Log Aktivitas** (`ActivityLogController`, `admin/activity_logs/index.blade.php`) yang mencatat perubahan profil (`old -> new`), registrasi wajah, dan absensi.
- **[2026-11-30] [[Notifikasi Unread & Toast Absensi Admin]]**: Memperbarui `AbsensiController::index()` dan `getNotifications()` untuk melacak `absensi_last_seen_id` di session sehingga badge sidebar **Absensi** hanya menghitung absensi baru yang belum dilihat dan otomatis reset saat halaman Absensi dibuka, serta menampilkan toast notifikasi real-time di `include/admin/sidebar.blade.php`.
- **[2026-11-30] [[Fix Perhitungan Status Telat Data Lama]]**: Memperbarui `AbsensiController::index()` dan `admin/absensi/index.blade.php` untuk menghitung `effective_menit_telat` dari `jam_masuk` terhadap `AttendanceRule` apabila `menit_telat` pada data lama bernilai `0`.
- **[2026-11-30] [[Sidebar Absensi, Notifikasi & Potongan Gaji Telat Otomatis]]**: Menambahkan menu sidebar **Absensi** dengan badge notifikasi real-time (`GET /admin/absensi/notifikasi`), model & tabel `attendance_rules` (`jam_masuk_maksimal`, `toleransi_menit`, `jam_pulang_minimal`, `potongan_telat`, `potong_gaji_otomatis`), serta pemotongan gaji otomatis + pencatatan di `penggajians` melalui `AttendanceBiometricService::evaluateLatenessAndDeduct()`.
- **[2026-11-30] [[Fallback Kamera & Upload Wajah User]]**: Memperbaiki inisialisasi kamera di `user/absensi/index.blade.php` dengan fallback constraint `{ video: true }`, pesan error spesifik (`NotAllowedError`, `NotFoundError`, `NotReadableError`), tombol *Coba Aktifkan Kamera Lagi*, serta opsi **Atau Upload Foto Wajah** untuk registrasi wajah pegawai tanpa kamera.
- **[2026-11-30] [[Input Wajah di Form Tambah/Edit Pegawai]]**: Menambahkan partial `admin/pegawai/_face_input.blade.php` (upload foto wajah atau ambil langsung dari kamera dengan ekstraksi deskriptor 128-d otomatis via `@vladmandic/face-api`), menyimpannya di `PegawaiController::applyFaceData()`, serta menampilkan badge status wajah di `admin/pegawai/index.blade.php`.
- **[2026-11-30] [[Fix Form Tambah/Edit Pegawai]]**: Menghapus textarea `alamat` dari `admin/pegawai/create.blade.php` & `edit.blade.php`, menjadikan `alamat` nullable di `PegawaiController.php` (serta validasi `email` unik, `password` confirmed, dan default `status_pegawai = 1`), dan menambahkan alert `@if ($errors->any())` agar pesan error validasi terlihat jelas.
- **[2026-11-30] [[Peta Interaktif Lokasi Kantor (Leaflet)]]**: Menambahkan peta interaktif Leaflet + OpenStreetMap di `admin/lokasi_kantor/index.blade.php` (klik peta, geser pin, lingkaran radius live, pencarian alamat Nominatim) serta endpoint fallback IP server-side `LokasiKantorController::ipLocation()`.
- **[2026-11-30] [[Fix Geolocation Fallback & Secure Context]]**: Menambahkan fallback akurasi rendah (`enableHighAccuracy: false`) serta fallback IP geolocation (`ipwho.is`) pada tombol *Ambil Lokasi Saya Saat Ini* di `admin/lokasi_kantor/index.blade.php` dan `admin/absensi/index.blade.php` (karena domain HTTP `.test` memblokir `navigator.geolocation`), serta pesan `isSecureContext` yang jelas di `user/absensi/index.blade.php`.
- **[2026-11-30] [[Multi-Lokasi Kantor & Penempatan Pegawai]]**: Menambahkan menu sidebar baru **Lokasi Kantor** (`LokasiKantorController`, `admin/lokasi_kantor/index.blade.php`) untuk CRUD daftar kantor & radius geofence. Mengubah label wilayah di form pegawai menjadi **Alamat Pegawai**, menambahkan pilihan **Lokasi yang akan ditempatkan** (`users.office_setting_id`), serta mengarahkan validasi GPS absensi (`AttendanceBiometricService::verifyLocation`) ke kantor tempat pegawai tersebut ditempatkan.
- **[2026-11-30] [[Fix API Wilayah Indonesia]]**: Mengatasi bug API wilayah yang sering gagal/timeout dengan menambahkan `getProvinsi()`, cache 7 hari, retry, dan fallback mirror (`emsifa.github.io` -> `www.emsifa.com`) di `WilayahController.php`, memperbarui `PegawaiController.php`, `routes/web.php`, serta mengarahkan `admin/pegawai/create.blade.php` dan `edit.blade.php` ke endpoint lokal.
- **[2026-11-30] [[Absensi Wajah + Geofencing Lokasi]]**: Menambahkan validasi lokasi GPS (Haversine geofence) di sisi browser dan server melalui `[[AttendanceBiometricService]]`, pengaturan titik koordinat & radius kantor oleh Admin (`[[OfficeSetting]]`), serta pemindai wajah otomatis di halaman Admin Absensi (`AbsensiController.php`, `WelcomeController.php`, `user/absensi/index.blade.php`, `admin/absensi/index.blade.php`, dan migrasi `2026_11_30_000002_add_location_and_office_settings.php`).
- **[2026-11-30] [[Absensi Wajah (Face Recognition)]]**: Mengubah alur absensi manual pegawai menjadi absensi pengenalan wajah menggunakan `@vladmandic/face-api` + verifikasi deskriptor 128-d di sisi server (`WelcomeController.php`, `routes/web.php`, `resources/views/user/absensi/index.blade.php`, `resources/views/admin/absensi/index.blade.php`, dan migrasi `2026_11_30_000001_add_face_recognition_columns.php`).

## 📌 TODO Roadmap & Next Steps
- [x] Tambahkan kolom `face_descriptor`, `face_photo`, `metode_absen`, dan `face_distance` melalui migrasi
- [x] Implementasi registrasi dan verifikasi wajah di `WelcomeController` dan view absensi
- [x] Jalankan `php artisan migrate` setelah layanan MySQL Laragon aktif
- [ ] Uji coba end-to-end registrasi wajah, absen masuk, dan absen pulang di browser (HTTPS atau `localhost`)
