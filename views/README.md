# Folder Views

## Deskripsi
Folder `views` berisi semua file template/view yang menampilkan tampilan HTML kepada user. View adalah bagian yang menangani presentasi data kepada user. Semua file di folder ini berisi HTML dengan embedded PHP untuk menampilkan data dinamis.

## Struktur Folder

```
views/
├── auth/              # View untuk autentikasi (login, register)
├── layouts/           # Template layout untuk owner dan staff
├── owner/             # View untuk fitur owner
└── staff/             # View untuk fitur staff
```

## File yang Terdapat di Folder Ini

### Folder `auth/` - Autentikasi

#### 1. `login.php`
**Fungsi:**
- Menampilkan form login
- Form untuk input email dan password
- Checkbox "Ingat saya"
- Link ke halaman registrasi
- Menampilkan pesan error/success (jika ada)
- Styling dengan gradient pink/purple sesuai tema

**Digunakan oleh:** `controllers/auth/login.php`

---

#### 2. `register.php`
**Fungsi:**
- Menampilkan form registrasi
- Form untuk input: nama, email, password, konfirmasi password, role
- Link ke halaman login
- Menampilkan pesan error/success (jika ada)
- Styling dengan gradient pink/purple sesuai tema

**Digunakan oleh:** `controllers/auth/register.php`

---

### Folder `layouts/` - Template Layout

#### 1. `owner.php`
**Fungsi:**
- Template layout utama untuk semua halaman owner
- Berisi header dengan sidebar navigation
- Menu navigasi: Dashboard, Obat/Alkes, Staff, Laporan Stok, Riwayat Aktivitas, Profil
- Menampilkan foto profil dan nama user di sidebar
- Logout button
- Menggunakan Bootstrap 5 dan Bootstrap Icons
- Styling dengan gradient purple

**Digunakan oleh:** Semua view di folder `owner/`

---

#### 2. `owner_footer.php`
**Fungsi:**
- Footer untuk layout owner
- Menutup tag HTML yang dibuka di `owner.php`
- Menambahkan script JavaScript jika diperlukan

**Digunakan oleh:** Semua view di folder `owner/`

---

#### 3. `staff.php`
**Fungsi:**
- Template layout utama untuk semua halaman staff
- Berisi header dengan sidebar navigation
- Menu navigasi: Dashboard, Obat/Alkes, Laporan Stok, Riwayat Aktivitas, Profil
- Menampilkan foto profil dan nama user di sidebar
- Logout button
- Menggunakan Bootstrap 5 dan Bootstrap Icons
- Styling dengan gradient green

**Digunakan oleh:** Semua view di folder `staff/`

---

#### 4. `staff_footer.php`
**Fungsi:**
- Footer untuk layout staff
- Menutup tag HTML yang dibuka di `staff.php`
- Menambahkan script JavaScript jika diperlukan

**Digunakan oleh:** Semua view di folder `staff/`

---

### Folder `owner/` - View Owner

#### 1. `dashboard.php`
**Fungsi:**
- Menampilkan dashboard owner
- Statistik: Total Obat, Total Stok, Stok Menipis, Laporan Baru
- Card dengan icon dan angka statistik
- Styling dengan gradient cards

**Digunakan oleh:** `controllers/dashboard.php` (untuk owner)

---

#### 2. `obat/index.php`
**Fungsi:**
- Menampilkan daftar obat/alkes dengan tabel
- Tombol tambah obat (modal)
- Tombol edit dan hapus untuk setiap obat
- Search/filter obat
- Pagination
- Modal untuk form tambah/edit obat

**Digunakan oleh:** `controllers/owner/obat.php`

---

#### 3. `staff/index.php`
**Fungsi:**
- Menampilkan daftar staff dengan tabel
- Tombol tambah staff (modal)
- Tombol edit, ubah password, dan hapus untuk setiap staff
- Menampilkan status aktif/non-aktif
- Pagination
- Modal untuk form tambah/edit staff

**Digunakan oleh:** `controllers/owner/staff.php`

---

#### 4. `laporan/index.php`
**Fungsi:**
- Menampilkan daftar laporan stok dengan tabel
- Filter berdasarkan tanggal
- Tombol cetak laporan
- Menampilkan detail laporan (obat, stok awal, stok akhir, dll)
- Pagination

**Digunakan oleh:** `controllers/owner/laporan.php`

---

#### 5. `laporan/cetak.php`
**Fungsi:**
- Halaman untuk mencetak laporan stok
- Layout khusus untuk print (tanpa sidebar, header minimal)
- Menampilkan detail laporan dalam format yang siap dicetak
- Tombol print

**Digunakan oleh:** `controllers/owner/laporan.php` (untuk cetak)

---

#### 6. `riwayat/index.php`
**Fungsi:**
- Menampilkan riwayat aktivitas dengan tabel
- Filter berdasarkan tanggal
- Menampilkan: user, aktivitas, waktu, detail
- Pagination
- Icon berbeda untuk setiap jenis aktivitas

**Digunakan oleh:** `controllers/owner/riwayat.php`

---

#### 7. `profil/owner.php`
**Fungsi:**
- Menampilkan profil owner
- Form edit profil (nama, email, foto)
- Upload foto profil dengan preview
- Form ubah password
- Tombol hapus foto
- Styling dengan gradient cards

**Digunakan oleh:** `controllers/owner/profil.php`

---

### Folder `staff/` - View Staff

#### 1. `dashboard.php`
**Fungsi:**
- Menampilkan dashboard staff
- Statistik: Total Obat, Stok Menipis, Laporan Hari Ini
- Card dengan icon dan angka statistik
- Styling dengan gradient cards

**Digunakan oleh:** `controllers/dashboard.php` (untuk staff)

---

#### 2. `obat/index.php`
**Fungsi:**
- Menampilkan daftar obat/alkes dengan tabel (read-only)
- Search/filter obat
- Tidak ada tombol tambah/edit/hapus
- Pagination

**Digunakan oleh:** `controllers/staff/obat.php`

---

#### 3. `laporan/index.php`
**Fungsi:**
- Form untuk membuat laporan stok baru
- Menampilkan daftar laporan yang dibuat oleh staff tersebut
- Tombol cetak laporan
- Filter berdasarkan tanggal
- Pagination

**Digunakan oleh:** `controllers/staff/laporan.php`

---

#### 4. `laporan/cetak.php`
**Fungsi:**
- Halaman untuk mencetak laporan stok
- Layout khusus untuk print
- Menampilkan detail laporan dalam format yang siap dicetak
- Tombol print

**Digunakan oleh:** `controllers/staff/laporan.php` (untuk cetak)

---

#### 5. `riwayat/index.php`
**Fungsi:**
- Menampilkan riwayat aktivitas staff tersebut saja
- Filter berdasarkan tanggal
- Menampilkan: aktivitas, waktu, detail
- Pagination

**Digunakan oleh:** `controllers/staff/riwayat.php`

---

#### 6. `profil/staff.php`
**Fungsi:**
- Menampilkan profil staff
- Form edit profil (nama, email, foto)
- Upload foto profil dengan preview
- Form ubah password
- Tombol hapus foto
- Styling dengan gradient cards

**Digunakan oleh:** `controllers/staff/profil.php`

---

## Cara Menggunakan View

View dipanggil dari controller menggunakan `include`:
```php
include __DIR__ . '/../views/owner/dashboard.php';
```

View yang menggunakan layout harus meng-include layout di awal:
```php
<?php include __DIR__ . '/../../layouts/owner.php'; ?>
```

Dan menutup dengan footer di akhir:
```php
<?php include __DIR__ . '/../../layouts/owner_footer.php'; ?>
```

## Variabel yang Biasa Digunakan

- `$user`: Data user yang sedang login
- `$pageTitle`: Judul halaman
- `$success`: Pesan success (dari flash message)
- `$error`: Pesan error (dari flash message)
- Variabel lain sesuai dengan data yang ditampilkan

## Styling

- Menggunakan Bootstrap 5 untuk framework CSS
- Menggunakan Bootstrap Icons untuk icon
- Custom CSS untuk gradient dan styling khusus
- Responsive design untuk mobile dan desktop

## Catatan Penting

- Semua output HTML harus di-escape menggunakan fungsi `e()` untuk mencegah XSS
- Gunakan fungsi helper dari `includes/functions.php` untuk operasi umum
- Pastikan semua form menggunakan CSRF protection (jika diperlukan)
- Validasi input dilakukan di controller, bukan di view

