# File index.php

## Deskripsi
File `index.php` adalah file utama aplikasi yang berfungsi sebagai **router** atau pengarah request. File ini menentukan controller mana yang akan dipanggil berdasarkan URL yang diakses oleh user.

## Fungsi Utama

1. **Routing**: Mengarahkan request ke controller yang sesuai berdasarkan URL
2. **Entry Point**: Merupakan titik masuk utama aplikasi
3. **URL Rewriting**: Menangani URL yang lebih bersih (tanpa `.php`)

## Cara Kerja

1. User mengakses URL (misalnya: `http://localhost/apotikjoki/login.php`)
2. Web server (Apache) mengarahkan request ke `index.php` (jika menggunakan `.htaccess`)
3. `index.php` membaca parameter dari URL
4. `index.php` menentukan controller mana yang harus dipanggil
5. Controller dipanggil dan memproses request
6. Hasil ditampilkan ke user

## Struktur Routing

File ini menggunakan routing sederhana berdasarkan nama file:

```php
// Contoh URL dan controller yang dipanggil:
/login.php          → controllers/auth/login.php
/register.php       → controllers/auth/register.php
/dashboard.php      → controllers/dashboard.php
/owner/obat.php     → controllers/owner/obat.php
/staff/laporan.php  → controllers/staff/laporan.php
```

## Kode Routing

File ini menggunakan sistem routing berbasis array mapping:

```php
// Array routing yang memetakan URL ke controller
$routes = [
    '' => 'redirect:login.php',
    'login.php' => 'auth/login.php',
    'register.php' => 'auth/register.php',
    'logout.php' => 'auth/logout.php',
    'dashboard.php' => 'dashboard.php',
    'owner/obat.php' => 'owner/obat.php',
    'owner/staff.php' => 'owner/staff.php',
    'owner/laporan.php' => 'owner/laporan.php',
    'owner/riwayat.php' => 'owner/riwayat.php',
    'owner/profil.php' => 'owner/profil.php',
    'staff/obat.php' => 'staff/obat.php',
    'staff/laporan.php' => 'staff/laporan.php',
    'staff/riwayat.php' => 'staff/riwayat.php',
    'staff/profil.php' => 'staff/profil.php',
];

// Mendapatkan path dari URL
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$path = str_replace(dirname($scriptName), '', parse_url($requestUri, PHP_URL_PATH));
$path = trim($path, '/');

// Jika path kosong atau index.php, redirect ke login
if (empty($path) || $path === 'index.php') {
    redirect(base_url('login.php'));
    exit;
}

// Cek apakah route ada di array
if (isset($routes[$path])) {
    $route = $routes[$path];
    
    // Handle redirect
    if (strpos($route, 'redirect:') === 0) {
        $redirectPath = substr($route, 9);
        redirect(base_url($redirectPath));
        exit;
    }
    
    // Include controller
    $filePath = __DIR__ . '/controllers/' . $route;
    if (file_exists($filePath)) {
        require_once $filePath;
    } else {
        http_response_code(404);
        die('Page not found');
    }
} else {
    // Route tidak ditemukan
    http_response_code(404);
    die('Page not found');
}
```

## Dukungan .htaccess

File ini bekerja dengan file `.htaccess` untuk URL rewriting:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

Ini memungkinkan URL yang lebih bersih tanpa perlu mengetik `.php`.

## Contoh Alur Request

### Contoh 1: User mengakses `/login.php`

1. Request masuk ke `index.php`
2. `index.php` membaca path: `login.php`
3. `index.php` mencari file: `controllers/auth/login.php`
4. File ditemukan, di-include
5. Controller `login.php` memproses:
   - Jika POST: validasi dan login
   - Jika GET: tampilkan form login
6. View `views/auth/login.php` ditampilkan

### Contoh 2: User mengakses `/owner/obat.php`

1. Request masuk ke `index.php`
2. `index.php` membaca path: `owner/obat.php`
3. `index.php` mencari file: `controllers/owner/obat.php`
4. File ditemukan, di-include
5. Controller `obat.php` memproses:
   - Cek autentikasi
   - Cek role (harus owner)
   - Proses CRUD obat
6. View `views/owner/obat/index.php` ditampilkan

## Catatan Penting

- File ini harus ada di root folder aplikasi
- Semua request harus melalui file ini (kecuali file statis seperti CSS, JS, gambar)
- File ini tidak menangani logika bisnis, hanya routing
- Logika bisnis ada di controller masing-masing
- Jika file controller tidak ditemukan, akan menampilkan error 404

## Keamanan

- File ini tidak mengekspos struktur folder ke user
- Hanya file yang ada di folder `controllers/` yang bisa diakses
- File lain di luar `controllers/` tidak bisa diakses langsung melalui URL

## Troubleshooting

### Error: "404 - Halaman tidak ditemukan"
- Pastikan file controller ada di folder `controllers/`
- Pastikan path URL sesuai dengan struktur folder controller
- Pastikan file `.htaccess` sudah dikonfigurasi dengan benar

### Error: "File tidak bisa di-include"
- Pastikan path file controller benar
- Pastikan permission file sudah tepat (readable)
- Cek error log PHP untuk detail error

---

**File ini adalah jantung dari sistem routing aplikasi**

