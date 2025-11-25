# Folder Controllers

## Deskripsi
Folder `controllers` berisi semua file controller yang menangani logika bisnis aplikasi. Controller adalah bagian yang menghubungkan antara view (tampilan) dengan model/database. Setiap controller menangani request dari user dan mengembalikan response yang sesuai.

## Struktur Folder

```
controllers/
├── auth/          # Controller untuk autentikasi (login, register, logout)
├── owner/         # Controller untuk fitur owner
├── staff/         # Controller untuk fitur staff
└── dashboard.php  # Controller untuk halaman dashboard
```

## File yang Terdapat di Folder Ini

### Folder `auth/` - Autentikasi

#### 1. `login.php`
**Fungsi:**
- Menangani proses login user
- Validasi email dan password
- Mengecek status aktif user (`is_active`)
- Membuat session jika login berhasil
- Redirect ke dashboard sesuai role (owner/staff)
- Menampilkan form login jika belum login

**Route:** `login.php`

---

#### 2. `register.php`
**Fungsi:**
- Menangani proses registrasi user baru
- Validasi input (nama, email, password, role)
- Hash password sebelum disimpan
- Membuat user baru di database
- Redirect ke halaman login setelah registrasi berhasil
- Menampilkan form registrasi

**Route:** `register.php`

---

#### 3. `logout.php`
**Fungsi:**
- Menghancurkan session user
- Redirect ke halaman login
- Membersihkan semua data session

**Route:** `logout.php`

---

### File `dashboard.php`
**Fungsi:**
- Menampilkan dashboard sesuai role user
- **Untuk Owner:**
  - Total obat/alkes
  - Total stok
  - Stok menipis (stok < 10)
  - Laporan baru hari ini
- **Untuk Staff:**
  - Total obat/alkes
  - Stok menipis
  - Laporan yang dibuat hari ini
- Memerlukan autentikasi (user harus login)

**Route:** `dashboard.php`

---

### Folder `owner/` - Fitur Owner

#### 1. `obat.php`
**Fungsi:**
- CRUD (Create, Read, Update, Delete) untuk obat/alkes
- Menampilkan daftar obat dengan pagination
- Menambah obat baru
- Mengedit data obat
- Menghapus obat
- Mencari obat berdasarkan nama/kode
- Filter berdasarkan kategori (Obat/Alkes)
- Hanya bisa diakses oleh owner

**Route:** `owner/obat.php`

---

#### 2. `staff.php`
**Fungsi:**
- CRUD untuk staff
- Menampilkan daftar staff dengan pagination
- Menambah staff baru
- Mengedit data staff (nama, email, role, status aktif)
- Mengubah password staff
- Menonaktifkan/mengaktifkan akun staff
- Menghapus staff
- Hanya bisa diakses oleh owner

**Route:** `owner/staff.php`

---

#### 3. `laporan.php`
**Fungsi:**
- Menampilkan daftar laporan stok
- Filter berdasarkan tanggal
- Mencetak laporan stok
- Menampilkan detail laporan
- Hanya bisa diakses oleh owner

**Route:** `owner/laporan.php`

---

#### 4. `riwayat.php`
**Fungsi:**
- Menampilkan riwayat aktivitas semua user
- Filter berdasarkan tanggal
- Menampilkan aktivitas seperti: tambah obat, edit obat, hapus obat, dll
- Pagination untuk riwayat
- Hanya bisa diakses oleh owner

**Route:** `owner/riwayat.php`

---

#### 5. `profil.php`
**Fungsi:**
- Menampilkan profil owner
- Mengedit profil (nama, email, foto)
- Mengubah password
- Upload foto profil
- Hapus foto profil
- Hanya bisa diakses oleh owner

**Route:** `owner/profil.php`

---

### Folder `staff/` - Fitur Staff

#### 1. `obat.php`
**Fungsi:**
- Menampilkan daftar obat/alkes (read-only untuk staff)
- Mencari obat berdasarkan nama/kode
- Filter berdasarkan kategori
- Tidak bisa menambah, mengedit, atau menghapus obat
- Hanya bisa diakses oleh staff

**Route:** `staff/obat.php`

---

#### 2. `laporan.php`
**Fungsi:**
- Membuat laporan stok baru
- Menampilkan daftar laporan yang dibuat oleh staff tersebut
- Mencetak laporan stok
- Filter berdasarkan tanggal
- Hanya bisa diakses oleh staff

**Route:** `staff/laporan.php`

---

#### 3. `riwayat.php`
**Fungsi:**
- Menampilkan riwayat aktivitas staff tersebut saja
- Filter berdasarkan tanggal
- Pagination untuk riwayat
- Hanya bisa diakses oleh staff

**Route:** `staff/riwayat.php`

---

#### 4. `profil.php`
**Fungsi:**
- Menampilkan profil staff
- Mengedit profil (nama, email, foto)
- Mengubah password
- Upload foto profil
- Hapus foto profil
- Hanya bisa diakses oleh staff

**Route:** `staff/profil.php`

---

## Alur Kerja Controller

1. **Request dari User** → Browser mengirim request ke `index.php`
2. **Routing** → `index.php` menentukan controller mana yang akan dipanggil
3. **Controller** → Controller memproses request:
   - Validasi input
   - Berinteraksi dengan database (melalui fungsi di `includes/database.php`)
   - Memproses logika bisnis
   - Menyiapkan data untuk ditampilkan
4. **View** → Controller memanggil view yang sesuai untuk menampilkan data
5. **Response** → Browser menampilkan hasil

## Keamanan

- Semua controller (kecuali auth) memerlukan autentikasi menggunakan `requireAuth()`
- Controller owner hanya bisa diakses oleh user dengan role `owner`
- Controller staff hanya bisa diakses oleh user dengan role `staff`
- Input dari user selalu di-validate dan di-sanitize sebelum diproses

## Catatan Penting

- Setiap controller harus meng-include file konfigurasi dan helper functions di awal
- Controller tidak boleh berisi HTML langsung, hanya logika PHP
- Semua output HTML ada di folder `views/`
- Gunakan fungsi helper dari `includes/functions.php` untuk operasi umum

