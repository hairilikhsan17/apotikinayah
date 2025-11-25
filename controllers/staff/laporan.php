<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

requireRole('staff');

$user = currentUser();
$pageTitle = 'Laporan Stok';
$error = getFlash('error');
$success = getFlash('success');

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    try {
        if ($_POST['action'] === 'create') {
            $id_obat = intval($_POST['id_obat'] ?? 0);
            $jumlah = intval($_POST['jumlah'] ?? 0);
            $tanggal = sanitize($_POST['tanggal'] ?? '');
            $keterangan = !empty($_POST['keterangan']) ? sanitize($_POST['keterangan']) : null;
            
            if (empty($id_obat) || empty($jumlah) || empty($tanggal)) {
                throw new Exception('Semua field wajib harus diisi.');
            }
            
            if ($jumlah < 1) {
                throw new Exception('Jumlah harus lebih dari 0.');
            }
            
            dbBeginTransaction();
            
            $id = dbInsert(
                "INSERT INTO laporan_stok (id_obat, id_staff, jumlah, tanggal, keterangan, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())",
                [$id_obat, $user['id'], $jumlah, $tanggal, $keterangan]
            );
            
            // Catat riwayat aktivitas
            $obat = dbFetchOne("SELECT nama FROM obat_alkes WHERE id = ?", [$id_obat]);
            dbInsert(
                "INSERT INTO riwayat_aktivitas (id_staff, id_obat, jenis_aksi, tanggal, keterangan, created_at, updated_at) VALUES (?, ?, 'tambah', NOW(), ?, NOW(), NOW())",
                [$user['id'], $id_obat, 'Membuat laporan stok: ' . $obat['nama'] . ' - Jumlah: ' . $jumlah]
            );
            
            dbCommit();
            
            $laporan = dbFetchOne(
                "SELECT ls.*, oa.nama as nama_obat, oa.kategori 
                 FROM laporan_stok ls 
                 INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
                 WHERE ls.id = ?",
                [$id]
            );
            
            echo json_encode([
                'success' => true,
                'message' => 'Laporan stok berhasil dibuat.',
                'data' => $laporan
            ]);
            exit;
        }
        
        if ($_POST['action'] === 'update') {
            $id = intval($_POST['id'] ?? 0);
            $id_obat = intval($_POST['id_obat'] ?? 0);
            $jumlah = intval($_POST['jumlah'] ?? 0);
            $tanggal = sanitize($_POST['tanggal'] ?? '');
            $keterangan = !empty($_POST['keterangan']) ? sanitize($_POST['keterangan']) : null;
            
            if (empty($id_obat) || empty($jumlah) || empty($tanggal)) {
                throw new Exception('Semua field wajib harus diisi.');
            }
            
            // Check if laporan belongs to current staff
            $laporan = dbFetchOne("SELECT * FROM laporan_stok WHERE id = ? AND id_staff = ?", [$id, $user['id']]);
            if (!$laporan) {
                throw new Exception('Laporan tidak ditemukan atau tidak memiliki akses.');
            }
            
            dbBeginTransaction();
            
            dbExecute(
                "UPDATE laporan_stok SET id_obat = ?, jumlah = ?, tanggal = ?, keterangan = ?, updated_at = NOW() WHERE id = ?",
                [$id_obat, $jumlah, $tanggal, $keterangan, $id]
            );
            
            // Catat riwayat aktivitas
            $obat = dbFetchOne("SELECT nama FROM obat_alkes WHERE id = ?", [$id_obat]);
            dbInsert(
                "INSERT INTO riwayat_aktivitas (id_staff, id_obat, jenis_aksi, tanggal, keterangan, created_at, updated_at) VALUES (?, ?, 'update', NOW(), ?, NOW(), NOW())",
                [$user['id'], $id_obat, 'Memperbarui laporan stok: ' . $obat['nama'] . ' - Jumlah: ' . $jumlah]
            );
            
            dbCommit();
            
            $laporan = dbFetchOne(
                "SELECT ls.*, oa.nama as nama_obat, oa.kategori 
                 FROM laporan_stok ls 
                 INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
                 WHERE ls.id = ?",
                [$id]
            );
            
            echo json_encode([
                'success' => true,
                'message' => 'Laporan stok berhasil diperbarui.',
                'data' => $laporan
            ]);
            exit;
        }
        
        if ($_POST['action'] === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            
            // Check if laporan belongs to current staff
            $laporan = dbFetchOne(
                "SELECT ls.*, oa.nama as nama_obat 
                 FROM laporan_stok ls 
                 INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
                 WHERE ls.id = ? AND ls.id_staff = ?",
                [$id, $user['id']]
            );
            
            if (!$laporan) {
                throw new Exception('Laporan tidak ditemukan atau tidak memiliki akses.');
            }
            
            dbBeginTransaction();
            
            // Catat riwayat aktivitas sebelum hapus
            dbInsert(
                "INSERT INTO riwayat_aktivitas (id_staff, id_obat, jenis_aksi, tanggal, keterangan, created_at, updated_at) VALUES (?, ?, 'hapus', NOW(), ?, NOW(), NOW())",
                [$user['id'], $laporan['id_obat'], 'Menghapus laporan stok: ' . $laporan['nama_obat'] . ' - Jumlah: ' . $laporan['jumlah']]
            );
            
            dbExecute("DELETE FROM laporan_stok WHERE id = ?", [$id]);
            
            dbCommit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Laporan stok berhasil dihapus.'
            ]);
            exit;
        }
    } catch (Exception $e) {
        dbRollback();
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
        exit;
    }
}

// Handle GET request for edit
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'edit') {
    header('Content-Type: application/json');
    $id = intval($_GET['id'] ?? 0);
    $laporan = dbFetchOne(
        "SELECT ls.*, oa.nama as nama_obat, oa.kategori 
         FROM laporan_stok ls 
         INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
         WHERE ls.id = ? AND ls.id_staff = ?",
        [$id, $user['id']]
    );
    echo json_encode($laporan);
    exit;
}

// Handle cetak
if (isset($_GET['cetak'])) {
    $tanggalAwal = !empty($_GET['tanggal_awal']) ? sanitize($_GET['tanggal_awal']) : date('Y-m-01');
    $tanggalAkhir = !empty($_GET['tanggal_akhir']) ? sanitize($_GET['tanggal_akhir']) : date('Y-m-t');
    
    $laporanCetak = dbFetchAll(
        "SELECT ls.*, oa.nama as nama_obat, oa.kategori 
         FROM laporan_stok ls 
         INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
         WHERE ls.id_staff = ? AND DATE(ls.tanggal) >= ? AND DATE(ls.tanggal) <= ? 
         ORDER BY ls.tanggal DESC",
        [$user['id'], $tanggalAwal, $tanggalAkhir]
    );
    
    include __DIR__ . '/../../views/staff/laporan/cetak.php';
    exit;
}

// Get pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = getPaginationOffset($page, $perPage);

// Get total count
$total = dbFetchOne(
    "SELECT COUNT(*) as total FROM laporan_stok WHERE id_staff = ?",
    [$user['id']]
)['total'];
$totalPages = ceil($total / $perPage);

// Get laporan stok list
$laporanStok = dbFetchAll(
    "SELECT ls.*, oa.nama as nama_obat, oa.kategori 
     FROM laporan_stok ls 
     INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
     WHERE ls.id_staff = ? 
     ORDER BY ls.tanggal DESC, ls.created_at DESC 
     LIMIT ? OFFSET ?",
    [$user['id'], $perPage, $offset]
);

// Get obat alkes list for dropdown
$obatAlkes = dbFetchAll("SELECT id, nama FROM obat_alkes ORDER BY nama");

include __DIR__ . '/../../views/staff/laporan/index.php';

