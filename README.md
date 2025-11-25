# Aplikasi Stok Obat Apotek - Native PHP

Aplikasi manajemen stok obat dan alat kesehatan untuk apotek yang dibangun dengan Native PHP (tanpa framework).

## Deskripsi Aplikasi

Aplikasi ini digunakan untuk mengelola stok obat dan alat kesehatan di apotek. Aplikasi memiliki dua role utama:

- **Owner**: Dapat mengelola semua data (obat, staff, laporan, riwayat)
- **Staff**: Dapat melihat data dan membuat laporan stok

## Struktur Folder

```
apotikinayah/
├── config/              # Konfigurasi aplikasi
├── controllers/         # Controller (logika bisnis)
├── views/              # View (tampilan HTML)
├── includes/           # Helper functions
├── database/           # File SQL untuk database
├── storage/            # File upload (foto profil)
├── index.php           # File routing utama
└── README.md           # Dokumentasi ini
```

## Dokumentasi Folder

Setiap folder memiliki dokumentasi lengkap di file `README.md`:

- [📁 config/](config/README.md) - Konfigurasi aplikasi dan database
- [📁 controllers/](controllers/README.md) - Controller untuk semua fitur
- [📁 views/](views/README.md) - Template view untuk tampilan
- [📁 includes/](includes/README.md) - Helper functions dan database utilities
- [📁 database/](database/README.md) - File SQL dan struktur database
- [📁 storage/](storage/README.md) - Folder untuk file upload

## Instalasi

### 1. Persyaratan

- PHP 7.4 atau lebih tinggi
- MySQL/MariaDB
- Web Server (Apache/Nginx)
- phpMyAdmin (opsional, untuk mengelola database)

### 2. Setup Database

1. Buka phpMyAdmin
2. Import file `database/jokiapotiknatif.sql`
3. Atau jalankan perintah:
   ```bash
   mysql -u root -p < database/jokiapotiknatif.sql
   ```

### 3. Konfigurasi

Edit file `config/database.php` dan sesuaikan dengan kredensial database Anda:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'jokiapotiknatif');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Setup Storage

Pastikan folder `storage/photos/` memiliki permission yang tepat:

```bash
chmod 755 storage/photos
```

### 5. Akses Aplikasi

Buka browser dan akses:

```
http://localhost/apotikjoki/
```

## Fitur Aplikasi

### Fitur Owner

- ✅ Dashboard dengan statistik
- ✅ CRUD Obat/Alkes
- ✅ CRUD Staff
- ✅ Lihat semua Laporan Stok
- ✅ Lihat Riwayat Aktivitas semua user
- ✅ Kelola Profil (edit, upload foto, ubah password)

### Fitur Staff

- ✅ Dashboard dengan statistik
- ✅ Lihat Daftar Obat/Alkes (read-only)
- ✅ Buat Laporan Stok
- ✅ Lihat Riwayat Aktivitas sendiri
- ✅ Kelola Profil (edit, upload foto, ubah password)

### Fitur Umum

- ✅ Login/Register
- ✅ Session Management
- ✅ Upload Foto Profil
- ✅ Validasi Input
- ✅ Flash Messages
- ✅ Responsive Design

## Teknologi yang Digunakan

- **Backend**: Native PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework CSS**: Bootstrap 5
- **Icons**: Bootstrap Icons
- **Database Access**: PDO (PHP Data Objects)

## Keamanan

- ✅ Password di-hash menggunakan `password_hash()`
- ✅ Prepared Statements untuk mencegah SQL Injection
- ✅ Input validation dan sanitization
- ✅ XSS protection dengan fungsi `e()`
- ✅ Session security (httponly, secure cookies)
- ✅ File upload validation (type dan size)
- ✅ Role-based access control

## Struktur Database

Database: `jokiapotiknatif`

Tabel:

- `users` - Data user (owner dan staff)
- `obat_alkes` - Data obat dan alat kesehatan
- `laporan_stok` - Laporan stok yang dibuat staff
- `riwayat_aktivitas` - Log aktivitas user

Lihat [database/README.md](database/README.md) untuk detail lengkap.

## Routing

Aplikasi menggunakan routing sederhana melalui `index.php`:

- `login.php` → Halaman login
- `register.php` → Halaman registrasi
- `dashboard.php` → Dashboard (owner/staff)
- `owner/obat.php` → Kelola obat (owner)
- `owner/staff.php` → Kelola staff (owner)
- `owner/laporan.php` → Lihat laporan (owner)
- `owner/riwayat.php` → Lihat riwayat (owner)
- `owner/profil.php` → Profil owner
- `staff/obat.php` → Lihat obat (staff)
- `staff/laporan.php` → Buat laporan (staff)
- `staff/riwayat.php` → Lihat riwayat (staff)
- `staff/profil.php` → Profil staff

## Kontribusi

Jika ingin berkontribusi atau melaporkan bug, silakan buat issue atau pull request.

## Lisensi

Aplikasi ini dibuat untuk keperluan internal apotek.

---

**Dibuat dengan ❤️ untuk Apotek Inayah**
