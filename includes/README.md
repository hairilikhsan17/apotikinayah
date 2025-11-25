# Folder Includes

## Deskripsi
Folder `includes` berisi file-file helper dan fungsi-fungsi yang digunakan secara global di seluruh aplikasi. File-file di folder ini menyediakan fungsi-fungsi utilitas yang dapat digunakan berulang kali di berbagai bagian aplikasi.

## File yang Terdapat di Folder Ini

### 1. `database.php`
**Fungsi:**
- Menyediakan fungsi-fungsi untuk berinteraksi dengan database MySQL
- Membuat koneksi ke database
- Menyediakan fungsi helper untuk query database

**Fungsi-fungsi yang Tersedia:**

#### `getDbConnection()`
- Membuat dan mengembalikan koneksi PDO ke database
- Menggunakan konfigurasi dari `config/database.php`
- Mengembalikan instance PDO yang siap digunakan

#### `dbExecute($sql, $params = [])`
- Menjalankan query SQL (INSERT, UPDATE, DELETE)
- Parameter:
  - `$sql`: Query SQL dengan placeholder `?`
  - `$params`: Array parameter untuk query
- Mengembalikan jumlah baris yang terpengaruh

#### `dbFetchOne($sql, $params = [])`
- Menjalankan query SELECT dan mengembalikan satu baris hasil
- Parameter:
  - `$sql`: Query SQL dengan placeholder `?`
  - `$params`: Array parameter untuk query
- Mengembalikan array asosiatif dengan data baris pertama, atau `false` jika tidak ada

#### `dbFetchAll($sql, $params = [])`
- Menjalankan query SELECT dan mengembalikan semua baris hasil
- Parameter:
  - `$sql`: Query SQL dengan placeholder `?`
  - `$params`: Array parameter untuk query
- Mengembalikan array multidimensi dengan semua baris hasil

**Contoh Penggunaan:**
```php
// Insert data
dbExecute("INSERT INTO users (name, email) VALUES (?, ?)", ['John', 'john@example.com']);

// Get one row
$user = dbFetchOne("SELECT * FROM users WHERE id = ?", [1]);

// Get all rows
$users = dbFetchAll("SELECT * FROM users WHERE role = ?", ['staff']);
```

**Digunakan oleh:** Semua controller yang perlu berinteraksi dengan database

---

### 2. `functions.php`
**Fungsi:**
- Menyediakan fungsi-fungsi helper untuk operasi umum
- Fungsi untuk autentikasi dan session
- Fungsi untuk sanitasi dan validasi
- Fungsi untuk flash messages
- Fungsi untuk URL dan redirect

**Fungsi-fungsi yang Tersedia:**

#### Autentikasi & Session

##### `isAuthenticated()`
- Mengecek apakah user sudah login
- Mengembalikan `true` jika user sudah login, `false` jika belum

##### `requireAuth()`
- Memastikan user sudah login
- Jika belum login, redirect ke halaman login
- Juga mengecek status `is_active` user

##### `currentUser()`
- Mengembalikan data user yang sedang login dari session
- Mengembalikan array dengan data user (id, name, email, role, photo, dll)

##### `login($user)`
- Membuat session untuk user yang login
- Menyimpan data user ke session
- Parameter: `$user` - array data user dari database

##### `logout()`
- Menghancurkan session user
- Membersihkan semua data session

#### Password

##### `hashPassword($password)`
- Hash password menggunakan `password_hash()` dengan algoritma PASSWORD_DEFAULT
- Parameter: `$password` - password dalam plain text
- Mengembalikan password yang sudah di-hash

##### `verifyPassword($password, $hash)`
- Verifikasi password dengan hash yang tersimpan
- Parameter:
  - `$password`: Password dalam plain text
  - `$hash`: Password hash dari database
- Mengembalikan `true` jika password cocok, `false` jika tidak

#### Flash Messages

##### `setFlash($key, $message)`
- Menyimpan pesan flash ke session
- Parameter:
  - `$key`: Kunci pesan ('success', 'error', dll)
  - `$message`: Isi pesan

##### `getFlash($key)`
- Mengambil dan menghapus pesan flash dari session
- Parameter: `$key` - kunci pesan
- Mengembalikan pesan atau `null` jika tidak ada

#### URL & Redirect

##### `base_url($path = '')`
- Membuat URL lengkap dari path relatif
- Parameter: `$path` - path relatif (misalnya 'login.php', 'owner/obat.php')
- Mengembalikan URL lengkap (misalnya 'http://localhost/apotikjoki/login.php')

##### `redirect($url)`
- Redirect ke URL tertentu
- Parameter: `$url` - URL tujuan
- Menghentikan eksekusi script setelah redirect

#### Sanitasi & Validasi

##### `e($string)`
- Escape string untuk output HTML (mencegah XSS)
- Parameter: `$string` - string yang akan di-escape
- Mengembalikan string yang sudah di-escape

##### `old($key, $default = '')`
- Mengambil nilai input lama dari session (untuk form yang gagal)
- Parameter:
  - `$key`: Nama field
  - `$default`: Nilai default jika tidak ada
- Mengembalikan nilai input lama atau default

#### Pagination

##### `getPaginationOffset($page, $perPage)`
- Menghitung offset untuk pagination
- Parameter:
  - `$page`: Halaman saat ini (mulai dari 1)
  - `$perPage`: Jumlah item per halaman
- Mengembalikan offset untuk query SQL

**Contoh Penggunaan:**
```php
// Check authentication
requireAuth();

// Get current user
$user = currentUser();

// Set flash message
setFlash('success', 'Data berhasil disimpan');

// Get flash message
$success = getFlash('success');

// Redirect
redirect(base_url('dashboard.php'));

// Escape output
echo e($user['name']);

// Hash password
$hashed = hashPassword('password123');

// Verify password
if (verifyPassword('password123', $hashed)) {
    // Password cocok
}
```

**Digunakan oleh:** Semua controller dan view yang memerlukan fungsi helper

---

## Cara Menggunakan

File-file di folder ini di-include di awal setiap controller:
```php
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
```

## Catatan Penting

- File `database.php` menggunakan PDO untuk koneksi database (lebih aman dari SQL injection)
- Semua query menggunakan prepared statements dengan placeholder `?`
- Fungsi `e()` harus selalu digunakan untuk output HTML untuk mencegah XSS
- Flash messages otomatis dihapus setelah dibaca (sekali pakai)
- Password selalu di-hash sebelum disimpan ke database

