# Sistem Informasi Absensi Siswa Berbasis Web

Sistem informasi absensi siswa dibangun menggunakan **Laravel 12**, **Bootstrap 5**, dan **Blade Template**. Sistem ini dirancang untuk level **Web Junior** dengan kode yang sederhana dan mudah dipahami.

## Fitur Utama

### 1. Autentikasi
- Login Admin dan Guru
- Logout
- Role-based access control (Admin, Guru)

### 2. Data Master
- **Data Siswa**: CRUD siswa dengan NIS, nama, jenis kelamin, alamat, dan kelas
- **Data Guru**: CRUD guru dengan NIP, nama, jenis kelamin, dan alamat
- **Data Kelas**: CRUD kelas dengan nama dan wali kelas
- **Mata Pelajaran**: CRUD mata pelajaran dengan guru pengampu

### 3. Sistem Absensi
- Input absensi per kelas dan tanggal
- Status absensi: Hadir, Izin, Sakit, Alpha
- Edit dan hapus data absensi

### 4. Rekap & Laporan
- Rekap absensi per siswa
- Rekap absensi per kelas
- Laporan absensi dengan filter
- Export dan cetak laporan

### 5. Dashboard
- Statistik total siswa, guru, kelas
- Absensi hari ini
- Grafik kehadiran bulanan
- Menu cepat

## Struktur Database

```
users
├── id
├── name
├── email
├── password
├── role (admin, guru)
└── timestamps

siswas
├── id
├── nis (unique)
├── nama
├── jenis_kelamin
├── alamat
├── kelas_id (FK)
└── timestamps

gurus
├── id
├── nip (unique)
├── nama
├── jenis_kelamin
├── alamat
└── timestamps

kelas
├── id
├── nama_kelas (unique)
├── guru_id (FK, nullable)
└── timestamps

mapels
├── id
├── nama_mapel
├── guru_id (FK)
└── timestamps

absensis
├── id
├── siswa_id (FK)
├── kelas_id (FK)
├── tanggal
├── status (Hadir, Izin, Sakit, Alpha)
├── keterangan
├── guru_id (FK)
└── timestamps
└── unique(siswa_id, tanggal)
```

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── SiswaController.php
│   │   ├── GuruController.php
│   │   ├── KelasController.php
│   │   ├── MapelController.php
│   │   ├── AbsensiController.php
│   │   ├── LaporanController.php
│   │   └── UserController.php
│   └── Middleware/
│       └── CheckAdmin.php
└── Models/
    ├── User.php
    ├── Siswa.php
    ├── Guru.php
    ├── Kelas.php
    ├── Mapel.php
    └── Absensi.php

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── auth/
    │   └── login.blade.php
    ├── dashboard/
    │   └── index.blade.php
    ├── siswa/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── show.blade.php
    ├── guru/
    ├── kelas/
    ├── mapel/
    ├── absensi/
    │   ├── create.blade.php
    │   ├── list-siswa.blade.php
    │   ├── index.blade.php
    │   └── edit.blade.php
    ├── laporan/
    │   ├── rekap-absensi.blade.php
    │   ├── laporan-absensi.blade.php
    │   ├── laporan-result.blade.php
    │   ├── rekap-per-siswa.blade.php
    │   └── rekap-per-kelas.blade.php
    └── user/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php
```

## Setup & Instalasi

### 1. Clone atau Siapkan Project
```bash
cd c:\Projek\absensi
```

### 2. Jalankan Migrations
```bash
php artisan migrate
```

### 3. Buat Data Dummy (Optional)
Buka Laravel Tinker dan buat data admin:
```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);

App\Models\User::create([
    'name' => 'Guru 1',
    'email' => 'guru@example.com',
    'password' => bcrypt('password'),
    'role' => 'guru'
]);
```

### 4. Jalankan Development Server
```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

### 5. Login
- **Admin**: Email: `admin@example.com`, Password: `password`
- **Guru**: Email: `guru@example.com`, Password: `password`

## Menu & Navigasi

### Admin Dashboard
```
Dashboard
├── Data Master
│   ├── Data Siswa
│   ├── Data Guru
│   ├── Data Kelas
│   └── Mata Pelajaran
├── Absensi
│   ├── Input Absensi
│   └── Data Absensi
├── Laporan
│   ├── Rekap Absensi
│   └── Laporan Absensi
└── Pengaturan
    └── Manajemen User
```

### Guru Dashboard
```
Dashboard
├── Data Master
│   ├── Data Siswa (View)
│   ├── Data Guru (View)
│   ├── Data Kelas (View)
│   └── Mata Pelajaran (View)
├── Absensi
│   ├── Input Absensi *
│   └── Data Absensi *
└── Laporan
    ├── Rekap Absensi
    └── Laporan Absensi
```

*Guru bisa melakukan input dan edit absensi

## Petunjuk Penggunaan

### Input Absensi (Guru)
1. Login sebagai Guru
2. Klik "Input Absensi" di sidebar
3. Pilih Kelas
4. Pilih Tanggal
5. Sistem akan menampilkan daftar siswa
6. Pilih status untuk setiap siswa
7. Klik "Simpan Absensi"

### Edit Data Master (Admin)
1. Login sebagai Admin
2. Buka menu Data Master
3. Pilih data yang ingin dikelola
4. Klik tombol "Tambah" untuk menambah data baru
5. Klik "Edit" untuk mengubah data
6. Klik "Hapus" untuk menghapus data

### Lihat Laporan
1. Klik menu "Laporan Absensi"
2. Atur filter (Kelas, Siswa, Tanggal)
3. Klik "Cari"
4. Klik "Cetak" untuk mencetak laporan

### Manajemen User (Admin)
1. Login sebagai Admin
2. Klik menu "Manajemen User"
3. Tambah user baru dengan role Admin atau Guru
4. Edit atau hapus user sesuai kebutuhan

## Teknologi yang Digunakan

- **Backend**: Laravel 12
- **Database**: MySQL/SQLite
- **Frontend**: Bootstrap 5
- **Templating**: Blade Template
- **CSS**: Custom CSS + Bootstrap 5
- **Icons**: Bootstrap Icons

## Relasi Model

```
User (1) -- (many) Guru
User (1) -- (many) Absensi

Guru (1) -- (many) Kelas
Guru (1) -- (many) Mapel
Guru (1) -- (many) Absensi

Kelas (1) -- (many) Siswa
Kelas (1) -- (many) Absensi

Siswa (1) -- (many) Absensi

Mapel (many) -- (1) Guru

Absensi (many) -- (1) Siswa
Absensi (many) -- (1) Kelas
Absensi (many) -- (1) Guru
```

## Middleware & Security

- **Auth Middleware**: Melindungi semua route yang memerlukan login
- **Admin Middleware**: Membatasi akses ke halaman admin untuk user dengan role 'admin'
- **CSRF Protection**: Semua form dilindungi dengan token CSRF
- **Password Hashing**: Password disimpan dengan bcrypt

## Kode Standar

Kode dalam project ini mengikuti standar:
- **Clean Code**: Mudah dibaca dan dipahami
- **Laravel Conventions**: Mengikuti best practice Laravel
- **Simple Logic**: Tidak menggunakan teknik yang terlalu kompleks
- **Consistent Naming**: Penamaan yang konsisten dan deskriptif

## Tips Pengembangan Lanjutan

1. **Tambah Validasi**: Tambahkan lebih banyak validasi di form
2. **Notifikasi Email**: Kirim notifikasi email saat ada perubahan data penting
3. **Export PDF/Excel**: Gunakan library seperti Maatwebsite/Excel untuk export
4. **Audit Log**: Catat semua perubahan data untuk audit trail
5. **API**: Tambahkan REST API untuk aplikasi mobile

## Troubleshooting

### Masalah: Login tidak berfungsi
- Pastikan database sudah termigrasi dengan `php artisan migrate`
- Pastikan data user sudah ada di database
- Cek email dan password yang digunakan

### Masalah: Sidebar tidak tampil
- Pastikan Bootstrap CSS sudah di-load
- Cek console browser untuk error JavaScript
- Hard refresh halaman (Ctrl+Shift+R)

### Masalah: Form tidak menerima input
- Pastikan @csrf token ada di dalam form
- Cek validasi rule di controller
- Lihat pesan error yang ditampilkan

## Kontak & Support

Untuk pertanyaan atau masalah, silakan buat issue di repository ini.

---

**Happy Coding!** 🚀
