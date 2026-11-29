<div align="center">

# Aplikasi-HRD-MKT

**Sistem Informasi Manajemen Sumber Daya Manusia (HRD) Modern berbasis Laravel 11**  
Dilengkapi **Absensi Pengenalan Wajah (Face Recognition)**, **Geofencing Multi-Lokasi Kantor**, **Potongan Keterlambatan Otomatis**, dan **Antarmuka Neo-Skeuomorphism**.

<p>
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11" />
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+" />
  <img src="https://img.shields.io/badge/Bootstrap-5.2-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/License-MIT-10B981?style=for-the-badge" alt="MIT License" />
</p>

</div>

---

## Tentang Proyek

**Aplikasi-HRD-MKT** adalah aplikasi web manajemen HRD (*Human Resource Development*) yang dirancang untuk mempermudah pengelolaan data pegawai, absensi biometrik berbasis kamera, pengajuan cuti/izin, penggajian otomatis, hingga pelaporan PDF & Excel dalam satu sistem terintegrasi.

---

## Fitur Utama

### Portal Admin
- **Dashboard Analitik Real-Time**: Menampilkan KPI utama (Total Pegawai, Hadir Hari Ini, Cuti Pending, Izin/Sakit Hari Ini), grafik status absensi (*Doughnut Chart*), dan tren kehadiran tahunan (*Area Line Chart*).
- **Manajemen Pegawai & Jabatan**: CRUD data pegawai, jabatan, berkas, rekrutmen, input data wajah pegawai (kamera/upload), serta pemilihan alamat otomatis menggunakan API Wilayah Indonesia dengan mekanisme cache & fallback.
- **Multi-Lokasi Kantor & Geofencing**: Pengaturan banyak titik lokasi kantor beserta radius geofence menggunakan peta interaktif **Leaflet + OpenStreetMap** dan pencarian alamat Nominatim.
- **Aturan Kehadiran & Potongan Gaji Otomatis**: Konfigurasi jam masuk maksimal, toleransi keterlambatan, jam pulang minimal, dan kalkulasi potongan gaji telat otomatis ke modul penggajian.
- **Notifikasi Absensi Real-Time**: Badge unread pada sidebar Admin dan toast notifikasi saat ada pegawai yang melakukan absensi.
- **Penggajian, Cuti & Log Aktivitas**: Pengelolaan slip gaji, persetujuan cuti/izin sakit, pencatatan riwayat perubahan data (`ActivityLog`), serta ekspor laporan ke **PDF** dan **Excel**.

### Portal Pegawai (User)
- **Absensi Pengenalan Wajah (Face Recognition)**: Registrasi wajah dan absensi masuk/pulang menggunakan `@vladmandic/face-api` (ekstraksi deskriptor 128-dimensi di browser + verifikasi jarak Euclidean di server), lengkap dengan opsi fallback upload foto wajah.
- **Validasi Lokasi GPS (Geofencing)**: Verifikasi jarak lokasi pegawai menggunakan rumus Haversine terhadap kantor tempat pegawai ditempatkan.
- **Dashboard & Kalender Interaktif**: Ringkasan kehadiran pribadi, kalender interaktif per tanggal, serta desain **Neo-Skeuomorphism** yang responsif (dilengkapi *Bottom Navigation Bar* pada tampilan mobile).
- **Cuti, Slip Gaji & Profil**: Pengajuan dan pemantauan status cuti, detail slip gaji dalam format Rupiah, serta pembaruan profil dan foto profil.

---

## Teknologi yang Digunakan

| Kategori | Teknologi / Library |
| :--- | :--- |
| **Backend** | Laravel 11 (`^11.9`), PHP `^8.2`, Laravel Sanctum, Laravel Socialite |
| **Frontend** | Blade Templates, Bootstrap 5.2, Vite 5, SweetAlert2, Chart.js |
| **Biometrik & Peta** | `@vladmandic/face-api` (Face Recognition), Leaflet + OpenStreetMap |
| **Pelaporan & Ekspor** | `barryvdh/laravel-dompdf` (PDF), `maatwebsite/excel` (Excel) |
| **Database** | MySQL |

---

## Prasyarat

Pastikan perangkat Anda sudah terpasang:
- **PHP** `>= 8.2`
- **Composer**
- **Node.js & NPM**
- **MySQL / MariaDB** (misalnya melalui Laragon atau XAMPP)

---

## Panduan Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/Atsiila/Aplikasi-HRD-MKT.git
   cd Aplikasi-HRD-MKT
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di `.env`:
   ```env
   APP_NAME=Aplikasi-HRD-MKT
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migrasi database**
   ```bash
   php artisan migrate
   ```

5. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000` atau `http://localhost:8000`.

> **Catatan Kamera & GPS:**  
> Fitur **Absensi Wajah** dan **Geolocation GPS** membutuhkan *Secure Context* dari browser. Gunakan `localhost` / `127.0.0.1` saat pengembangan lokal atau aktifkan **HTTPS** jika dijalankan melalui domain virtual host (`.test`) / server produksi.

---

## Struktur Direktori Utama

```text
Aplikasi-HRD-MKT/
├── app/
│   ├── Http/Controllers/      # Controller Admin, User, API, Absensi, Lokasi, Penggajian
│   ├── Models/                # Model Eloquent (User, Absensi, OfficeSetting, AttendanceRule, dll.)
│   └── Services/              # AttendanceBiometricService (verifikasi wajah, geofence, telat)
├── database/
│   └── migrations/            # Skema tabel & migrasi biometrik, lokasi, log aktivitas
├── public/
│   ├── admin/assets/css/      # Tema Neo-Skeuomorphism Admin
│   └── user/assets/css/       # Tema Neo-Skeuomorphism Portal User
├── resources/views/
│   ├── admin/                 # Halaman Admin (Dashboard, Pegawai, Absensi, Lokasi, Log)
│   └── user/                  # Halaman User (Dashboard, Absensi Wajah, Cuti, Gaji, Profil)
└── routes/
    └── web.php                # Definisi route web Admin & Pegawai
```

---

## Lisensi

Proyek ini dirilis di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
