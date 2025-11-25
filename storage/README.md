# Folder Storage

## Deskripsi
Folder `storage` berisi file-file yang di-upload oleh user, seperti foto profil. Folder ini digunakan untuk menyimpan file-file yang dihasilkan atau di-upload oleh aplikasi.

## Struktur Folder

```
storage/
└── photos/          # Folder untuk menyimpan foto profil user
```

## Folder yang Terdapat di Folder Ini

### Folder `photos/`
**Fungsi:**
- Menyimpan foto profil user (owner dan staff)
- File foto yang di-upload melalui form profil
- Nama file menggunakan format: `timestamp_userid.extension` (misalnya: `1234567890_1.jpg`)

**Konfigurasi:**
- Path folder: `storage/photos/`
- Didefinisikan di `config/app.php` sebagai `UPLOAD_PATH`
- Permission folder: 0755 (readable dan writable)

**File yang Disimpan:**
- Foto profil owner
- Foto profil staff
- Format file yang didukung: JPG, PNG, GIF
- Ukuran maksimal: 2MB

**Keamanan:**
- File `.htaccess` di folder ini untuk mengizinkan akses ke file gambar
- Validasi file type dan size dilakukan di controller sebelum upload
- File lama otomatis dihapus saat user upload foto baru

**Akses File:**
- File dapat diakses melalui URL: `http://localhost/apotikjoki/storage/photos/nama_file.jpg`
- Path relatif: `storage/photos/nama_file.jpg`
- Menggunakan fungsi `base_url('storage/photos/' . $filename)` untuk membuat URL lengkap

## Cara Menggunakan

### Upload Foto (dari Controller):
```php
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = UPLOAD_PATH; // storage/photos/
    
    // Validasi file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
    if (!in_array($_FILES['photo']['type'], $allowedTypes)) {
        // Error: format tidak didukung
    }
    
    // Validasi file size (max 2MB)
    if ($_FILES['photo']['size'] > 2097152) {
        // Error: file terlalu besar
    }
    
    // Hapus foto lama jika ada
    if ($oldPhoto && file_exists($uploadDir . '/' . $oldPhoto)) {
        unlink($uploadDir . '/' . $oldPhoto);
    }
    
    // Generate nama file baru
    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $photoName = time() . '_' . $user['id'] . '.' . $ext;
    $uploadPath = $uploadDir . '/' . $photoName;
    
    // Upload file
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
        // Simpan nama file ke database
        $photo = $photoName;
    }
}
```

### Menampilkan Foto (dari View):
```php
<?php if ($user['photo']): ?>
    <img src="<?= base_url('storage/photos/' . $user['photo']) ?>" alt="Foto Profil">
<?php else: ?>
    <i class="bi bi-person-circle"></i>
<?php endif; ?>
```

## Catatan Penting

- Pastikan folder `storage/photos/` memiliki permission yang tepat (755 atau 775)
- Folder ini harus writable oleh web server
- Jangan commit file foto ke repository (tambahkan ke `.gitignore`)
- Backup folder ini secara berkala untuk keamanan data
- File `.htaccess` di folder ini memastikan hanya file gambar yang bisa diakses
- Validasi file selalu dilakukan di server-side (controller), bukan hanya di client-side

## File `.htaccess`

File `.htaccess` di folder `photos/` berisi:
```apache
# Allow access to photos
Options -Indexes
<FilesMatch "\.(jpg|jpeg|png|gif)$">
    Order allow,deny
    Allow from all
</FilesMatch>
```

Fungsi:
- Mencegah directory listing (tidak bisa melihat daftar file)
- Hanya mengizinkan akses ke file dengan ekstensi gambar (jpg, jpeg, png, gif)
- Mencegah akses ke file lain yang mungkin ada di folder ini

