# Folder Database

## Deskripsi
Folder `database` berisi file-file yang berkaitan dengan database, seperti file SQL untuk membuat struktur database dan tabel-tabel yang diperlukan oleh aplikasi.

## File yang Terdapat di Folder Ini

### 1. `jokiapotiknatif.sql`
**Fungsi:**
- File SQL yang berisi DDL (Data Definition Language) untuk membuat database dan tabel-tabel
- Berisi perintah untuk membuat database `jokiapotiknatif`
- Berisi perintah untuk membuat semua tabel yang diperlukan aplikasi

**Struktur Database:**

#### Database: `jokiapotiknatif`

#### Tabel 1: `users`
**Fungsi:** Menyimpan data user (owner dan staff)

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT): ID unik user
- `name` (VARCHAR(255)): Nama user
- `email` (VARCHAR(255), UNIQUE): Email user (harus unik)
- `password` (VARCHAR(255)): Password yang sudah di-hash
- `role` (ENUM('owner', 'staff', 'admin')): Role user
- `is_active` (TINYINT(1), DEFAULT 1): Status aktif (1 = aktif, 0 = non-aktif)
- `photo` (VARCHAR(255), NULL): Nama file foto profil
- `created_at` (TIMESTAMP): Waktu pembuatan akun
- `updated_at` (TIMESTAMP): Waktu terakhir update

**Index:**
- PRIMARY KEY pada `id`
- UNIQUE pada `email`

---

#### Tabel 2: `obat_alkes`
**Fungsi:** Menyimpan data obat dan alat kesehatan

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT): ID unik obat/alkes
- `kode` (VARCHAR(50), UNIQUE): Kode obat/alkes (harus unik)
- `nama` (VARCHAR(255)): Nama obat/alkes
- `kategori` (ENUM('Obat', 'Alkes')): Kategori (Obat atau Alat Kesehatan)
- `stok` (INT, DEFAULT 0): Jumlah stok saat ini
- `satuan` (VARCHAR(50)): Satuan (misalnya: box, botol, strip)
- `harga_beli` (DECIMAL(10,2)): Harga beli
- `harga_jual` (DECIMAL(10,2)): Harga jual
- `expired_date` (DATE, NULL): Tanggal kadaluarsa (bisa NULL)
- `created_at` (TIMESTAMP): Waktu pembuatan data
- `updated_at` (TIMESTAMP): Waktu terakhir update

**Index:**
- PRIMARY KEY pada `id`
- UNIQUE pada `kode`

---

#### Tabel 3: `laporan_stok`
**Fungsi:** Menyimpan laporan stok yang dibuat oleh staff

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT): ID unik laporan
- `id_staff` (INT): ID staff yang membuat laporan (foreign key ke `users.id`)
- `tanggal` (DATE): Tanggal laporan
- `keterangan` (TEXT, NULL): Keterangan laporan
- `created_at` (TIMESTAMP): Waktu pembuatan laporan
- `updated_at` (TIMESTAMP): Waktu terakhir update

**Index:**
- PRIMARY KEY pada `id`
- FOREIGN KEY pada `id_staff` ke `users.id` (ON DELETE CASCADE)

---

#### Tabel 4: `riwayat_aktivitas`
**Fungsi:** Menyimpan riwayat aktivitas user (log aktivitas)

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT): ID unik riwayat
- `id_user` (INT): ID user yang melakukan aktivitas (foreign key ke `users.id`)
- `aktivitas` (VARCHAR(255)): Jenis aktivitas (misalnya: 'Tambah Obat', 'Edit Obat', 'Hapus Obat', dll)
- `detail` (TEXT, NULL): Detail aktivitas (JSON atau text)
- `created_at` (TIMESTAMP): Waktu aktivitas dilakukan

**Index:**
- PRIMARY KEY pada `id`
- FOREIGN KEY pada `id_user` ke `users.id` (ON DELETE CASCADE)
- INDEX pada `created_at` untuk performa query

---

## Cara Menggunakan

### Import Database ke phpMyAdmin:

1. Buka phpMyAdmin di browser
2. Klik tab "Import"
3. Klik "Choose File" dan pilih file `jokiapotiknatif.sql`
4. Klik "Go" untuk mengimpor database
5. Database `jokiapotiknatif` akan dibuat beserta semua tabelnya

### Atau menggunakan Command Line:

```bash
mysql -u root -p < database/jokiapotiknatif.sql
```

### Atau menggunakan MySQL Workbench:

1. Buka MySQL Workbench
2. Connect ke database server
3. File → Open SQL Script → Pilih `jokiapotiknatif.sql`
4. Jalankan script (Execute)

## Catatan Penting

- Pastikan MySQL/MariaDB sudah berjalan sebelum mengimpor database
- Pastikan user database memiliki hak untuk membuat database dan tabel
- Setelah database dibuat, pastikan konfigurasi di `config/database.php` sesuai dengan kredensial database Anda
- Backup database secara berkala untuk keamanan data
- Jangan commit file SQL yang berisi data sensitif ke repository publik

## Relasi Tabel

```
users (1) ──< (many) laporan_stok
users (1) ──< (many) riwayat_aktivitas
```

- Satu user bisa membuat banyak laporan stok
- Satu user bisa memiliki banyak riwayat aktivitas
- Jika user dihapus, laporan dan riwayat terkait juga akan terhapus (CASCADE)

