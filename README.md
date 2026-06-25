# Sistem Absensi Security GPA

Aplikasi absensi berbasis web untuk divisi **Security GPA** menggunakan Laravel 12, dengan validasi geolocation, webcam capture, dan pembatasan shift.

## Fitur

- **Dropdown dinamis** — Pilih nama satpam, departemen muncul otomatis (AJAX)
- **Geolocation** — Validasi radius 100 meter dari koordinat kantor
- **Webcam capture** — Foto bukti kehadiran real-time
- **Validasi shift** — Absensi hanya di jam shift + toleransi keterlambatan (15 menit)
- **UI profesional** — Desain modern untuk penggunaan kantor

## Persyaratan

- PHP >= 8.2 (Laragon sudah include)
- Composer (Laragon sudah include)
- MySQL >= 8.0 (via Laragon + HeidiSQL)
- Extension PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## Instalasi Cepat (Laragon + HeidiSQL)

### 1. Install Dependencies

Buka terminal di folder proyek:

```bash
cd "C:\Users\tmot\Documents\Absensi Security Final"
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe C:\laragon\bin\composer\composer.phar install
```

### 2. Konfigurasi Environment

```bash
copy .env.example .env
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan key:generate
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan storage:link
```

Edit file `.env` sesuai MySQL Laragon:

```env
DB_DATABASE=absensi_security
DB_USERNAME=root
DB_PASSWORD=

# Koordinat kantor (WAJIB disesuaikan!)
OFFICE_LATITUDE=-6.2088
OFFICE_LONGITUDE=106.8456
OFFICE_RADIUS_METERS=100

# Toleransi telat (menit)
SHIFT_LATE_TOLERANCE_MINUTES=15
```

> **Tips:** Dapatkan koordinat kantor dari Google Maps → klik kanan lokasi → salin lat/lng.

### 3. Buat Database & Seed Data

**Opsi A — HeidiSQL:**
1. Buka HeidiSQL → buat database `absensi_security`
2. Jalankan perintah setup:

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe database\setup_absensi.php
```

**Opsi B — Import SQL langsung di HeidiSQL:**

Import file `database/dummy_data.sql`, lalu:

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan migrate
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan storage:link
```

**Opsi C — Laravel Migration + Seeder (database baru):**

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan migrate
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan db:seed
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan storage:link
```

### 4. Jalankan Server

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan serve
```

Buka browser: **http://localhost:8000**

> Untuk testing webcam & GPS di HP: `php artisan serve --host=0.0.0.0`

**Atau** buat virtual host di Laragon yang mengarah ke folder `public/`.
## Struktur Database

```
departments     → Departemen (Security GPA)
employees       → Data satpam (Timot, Timoty, Timoti, Timothy, Timotot)
shifts          → Jadwal shift (Pagi, Siang, Malam — masing-masing 7 jam)
attendances     → Record absensi + foto + koordinat GPS
```

## Alur Absensi

```
1. Satpam buka halaman absensi
2. Sistem cek shift aktif & toleransi waktu
3. Satpam pilih nama → departemen muncul otomatis
4. GPS diambil otomatis → validasi radius 100m
5. Aktifkan kamera → ambil foto wajah
6. Tekan "Absen Sekarang"
7. Backend validasi: shift + GPS + duplikat
8. Foto disimpan, record absensi dibuat
```

## Data Dummy Pegawai

| Nama    | Kode    | Departemen   |
|---------|---------|--------------|
| Timot   | SEC-001 | Security GPA |
| Timoty  | SEC-002 | Security GPA |
| Timoti  | SEC-003 | Security GPA |
| Timothy | SEC-004 | Security GPA |
| Timotot | SEC-005 | Security GPA |

## Jadwal Shift

| Shift       | Mulai | Selesai | Durasi |
|-------------|-------|---------|--------|
| Shift Pagi  | 07:00 | 14:00   | 7 jam  |
| Shift Siang | 14:00 | 21:00   | 7 jam  |
| Shift Malam | 21:00 | 04:00   | 7 jam  |

Toleransi keterlambatan default: **15 menit** setelah jam mulai shift.

## Struktur File Penting

```
app/
├── Http/Controllers/
│   ├── AttendanceController.php    # Logika absensi + validasi
│   └── EmployeeController.php      # Dropdown dinamis
├── Models/
│   ├── Attendance.php
│   ├── Department.php
│   ├── Employee.php
│   └── Shift.php
└── Services/
    ├── GeoLocationService.php      # Haversine distance
    └── ShiftValidationService.php  # Validasi waktu shift

config/attendance.php               # Koordinat kantor & shift config
database/migrations/                # Schema database
database/seeders/DatabaseSeeder.php # Data dummy
resources/views/attendance/         # UI halaman absensi
routes/web.php                      # Routing
```

## API Endpoints

| Method | URL                      | Fungsi                    |
|--------|--------------------------|---------------------------|
| GET    | `/`                      | Halaman absensi           |
| GET    | `/api/employees/{id}`    | Detail pegawai (AJAX)     |
| GET    | `/api/attendance/status` | Cek status shift aktif  |
| POST   | `/api/attendance`        | Submit absensi            |

## Testing Geolocation (Development)

Untuk testing di localhost tanpa berada di kantor, sementara ubah di `.env`:

```env
OFFICE_RADIUS_METERS=999999
```

Atau set koordinat kantor sama dengan lokasi Anda saat ini.

## Lisensi

MIT
