# PANDUAN SETUP & RUNNING SISTEM ABSENSI SISWA

Dokumen ini menjelaskan cara setup dan menjalankan Sistem Informasi Absensi Siswa Berbasis Web dengan Laravel 12.

## Prasyarat

Pastikan Anda sudah menginstall:
- PHP 8.2 atau lebih tinggi
- Composer
- MySQL atau SQLite
- Git (optional)

## Langkah-Langkah Setup

### 1. Masuk ke Direktori Project

```bash
cd c:\Projek\absensi
```

### 2. Install Dependencies

Jika belum pernah menjalankan sebelumnya, install semua package yang diperlukan:

```bash
composer install
```

Jika sudah ada `vendor` folder, bisa skip langkah ini.

### 3. Setup File Environment

Pastikan file `.env` sudah ada dan sudah dikonfigurasi dengan benar untuk database:

```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database (jika menggunakan MySQL):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_db
DB_USERNAME=root
DB_PASSWORD=
```

Atau jika menggunakan SQLite (lebih mudah untuk testing lokal):

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migrations

Buat struktur database dengan menjalankan migrations:

```bash
php artisan migrate
```

Jika Anda ingin reset database dan jalankan ulang:

```bash
php artisan migrate:reset
php artisan migrate
```

### 6. Jalankan Seeder (Buat Data Dummy)

Buat data sample untuk testing:

```bash
php artisan db:seed
```

Data yang akan dibuat:
- **Admin User**: Email `admin@example.com`, Password `password`
- **Guru Users**: Email `budi@example.com`, `siti@example.com`, Password `password`
- **Data Guru**: 3 guru dengan detail lengkap
- **Data Kelas**: 3 kelas (X-A, X-B, XI-A) dengan wali kelas
- **Data Siswa**: 12 siswa terdistribusi di ketiga kelas
- **Mata Pelajaran**: 5 mata pelajaran dengan guru pengampu

### 7. Jalankan Development Server

Jalankan server Laravel dengan perintah:

```bash
php artisan serve
```

Server akan berjalan di: **http://127.0.0.1:8000**

Jika ingin menjalankan di port berbeda:

```bash
php artisan serve --port=8080
```

## Login Credentials

Setelah seeder berjalan, gunakan akun berikut untuk login:

### Admin
- **Email**: `admin@example.com`
- **Password**: `password`

### Guru 1
- **Email**: `budi@example.com`
- **Password**: `password`

### Guru 2
- **Email**: `siti@example.com`
- **Password**: `password`

## Navigasi & Fitur Testing

### Untuk Admin
1. Login dengan akun admin
2. Buka "Data Master" untuk test CRUD Siswa, Guru, Kelas, Mapel
3. Buka "Manajemen User" untuk menambah/edit/hapus user

### Untuk Guru
1. Login dengan akun guru
2. Klik "Input Absensi"
3. Pilih Kelas (misal: X-A)
4. Pilih Tanggal
5. Isi status kehadiran untuk setiap siswa
6. Klik "Simpan Absensi"
7. Buka "Data Absensi" untuk melihat data yang sudah disimpan
8. Buka "Laporan Absensi" untuk melihat laporan

## Troubleshooting

### Error: "SQLSTATE[HY000]: General error: 1030 Got error..."
**Solusi**: Jalankan perintah berikut:
```bash
php artisan migrate:refresh
php artisan db:seed
```

### Error: "No application encryption key has been generated..."
**Solusi**: Jalankan:
```bash
php artisan key:generate
```

### Error: "Class not found"
**Solusi**: Jalankan:
```bash
composer dump-autoload
```

### Database tidak bisa terkoneksi (MySQL)
**Solusi**: Pastikan:
1. MySQL service sudah running
2. Credentials `.env` sudah benar
3. Database `absensi_db` sudah dibuat atau biarkan Laravel yang buatkan

Untuk membuat database manual di MySQL:
```sql
CREATE DATABASE absensi_db;
```

### Halaman blank atau error 500
**Solusi**: 
1. Cek file `storage/logs/laravel.log` untuk melihat error detail
2. Jalankan `php artisan cache:clear`
3. Jalankan `php artisan config:cache`

## File & Folder Penting

```
project/
├── app/
│   ├── Http/Controllers/         # Semua controller
│   ├── Http/Middleware/          # Custom middleware
│   └── Models/                   # Database models
├── routes/
│   └── web.php                   # Semua routes
├── resources/
│   └── views/                    # Blade templates
├── database/
│   ├── migrations/               # Database schemas
│   └── seeders/                  # Data seeders
├── .env                          # Environment config
└── README_ABSENSI.md            # Dokumentasi lengkap
```

## Command Dasar Laravel yang Berguna

```bash
# Membersihkan cache
php artisan cache:clear
php artisan config:cache

# Reset database
php artisan migrate:reset
php artisan migrate:refresh

# Menjalankan seeder tertentu
php artisan db:seed --class=DatabaseSeeder

# Membuat model baru
php artisan make:model NamaModel -m

# Membuat controller baru
php artisan make:controller NamaController

# Membuat migration baru
php artisan make:migration create_tablename_table
```

## Development Tips

### 1. Menggunakan Laravel Tinker
REPL untuk testing kode PHP langsung:

```bash
php artisan tinker
```

Contoh di dalam tinker:
```php
App\Models\Siswa::count()
App\Models\User::where('role', 'admin')->first()
```

### 2. Debugging
Gunakan `dd()` dalam controller untuk debug:

```php
dd($variable); // Dump and die
```

Atau log:
```php
Log::info('Debug info', ['data' => $variable]);
```

Lihat log di: `storage/logs/laravel.log`

### 3. Test Email (lokally)
Di `.env`, gunakan `MAIL_DRIVER=log` untuk log email ke file log.

## Struktur Database ER Diagram

```
User (1) ──── (many) Guru
User (1) ──── (many) Absensi

Guru (1) ──── (many) Kelas
Guru (1) ──── (many) Mapel
Guru (1) ──── (many) Absensi

Kelas (1) ──── (many) Siswa
Kelas (1) ──── (many) Absensi

Siswa (1) ──── (many) Absensi
```

## Kontribusi & Pengembangan Lanjutan

Beberapa ide pengembangan:
1. **PDF Export**: Gunakan `barryvdh/laravel-dompdf`
2. **Excel Export**: Gunakan `maatwebsite/excel`
3. **Mobile App**: Buat API dan mobile app dengan Flutter/React Native
4. **Real-time Notification**: Gunakan WebSocket dengan Laravel Echo
5. **Advanced Analytics**: Tambahkan chart library seperti Chart.js

## FAQ

**Q: Bagaimana cara menambah pengguna admin baru?**
A: Login dengan admin, buka "Manajemen User", kemudian "Tambah User" dengan role "Admin".

**Q: Bagaimana cara reset password?**
A: Saat ini tidak ada fitur reset password otomatis. Admin bisa membuat user baru atau edit user lewat database.

**Q: Dapatkah guru melihat data guru lain?**
A: Ya, semua guru bisa melihat semua data master (siswa, guru, kelas, mapel) dalam mode read-only.

**Q: Bagaimana jika ingin mengubah struktur database?**
A: Buat migration baru dengan `php artisan make:migration`, update migration, kemudian jalankan `php artisan migrate`.

## Support

Jika ada masalah atau pertanyaan:
1. Cek file log di `storage/logs/`
2. Baca dokumentasi lengkap di `README_ABSENSI.md`
3. Cek kode di folder `app/Http/Controllers/`

---

**Selamat mencoba dan happy coding!** 🎉
