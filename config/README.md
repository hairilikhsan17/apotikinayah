# Folder Config

## Deskripsi
Folder `config` berisi file-file konfigurasi untuk aplikasi. Folder ini mengatur pengaturan dasar aplikasi seperti konfigurasi database, path aplikasi, dan pengaturan lainnya.

## File yang Terdapat di Folder Ini

### 1. `app.php`
**Fungsi:**
- Mengatur konfigurasi dasar aplikasi
- Mendefinisikan konstanta aplikasi seperti:
  - `APP_NAME`: Nama aplikasi (Apotik Joki)
  - `APP_URL`: URL dasar aplikasi
  - `APP_TIMEZONE`: Zona waktu aplikasi (Asia/Jakarta)
- Mendefinisikan path-path penting:
  - `BASE_PATH`: Path dasar aplikasi
  - `VIEWS_PATH`: Path ke folder views
  - `CONTROLLERS_PATH`: Path ke folder controllers
  - `INCLUDES_PATH`: Path ke folder includes
  - `UPLOAD_PATH`: Path untuk menyimpan file upload (storage/photos)
- Mengatur konfigurasi session (cookie httponly, secure, dll)
- Memulai session PHP jika belum dimulai

**Digunakan oleh:** Semua file PHP di aplikasi (di-include di awal setiap controller)

---

### 2. `database.php`
**Fungsi:**
- Mengatur konfigurasi koneksi database
- Menyimpan informasi koneksi database:
  - Host database (localhost)
  - Nama database (jokiapotiknatif)
  - Username database
  - Password database
  - Charset (utf8mb4)
- Menyediakan fungsi untuk mendapatkan konfigurasi database

**Digunakan oleh:** File `includes/database.php` untuk membuat koneksi ke database

---

## Cara Menggunakan

File-file di folder ini biasanya di-include di awal setiap file PHP menggunakan:
```php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
```

## Catatan Penting
- Jangan pernah commit file konfigurasi yang berisi informasi sensitif (seperti password) ke repository publik
- Pastikan file `.gitignore` mengabaikan file konfigurasi yang berisi informasi sensitif
- Ubah konfigurasi sesuai dengan environment (development, production, dll)

