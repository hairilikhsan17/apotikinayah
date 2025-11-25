<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

requireRole('owner');

$user = currentUser();
$pageTitle = 'Laporan Stok';
$error = getFlash('error');
$success = getFlash('success');

// Build query
$where = [];
$params = [];

if (!empty($_GET['tanggal_awal'])) {
    $where[] = "DATE(ls.tanggal) >= ?";
    $params[] = sanitize($_GET['tanggal_awal']);
}

if (!empty($_GET['tanggal_akhir'])) {
    $where[] = "DATE(ls.tanggal) <= ?";
    $params[] = sanitize($_GET['tanggal_akhir']);
}

if (!empty($_GET['id_staff'])) {
    $where[] = "ls.id_staff = ?";
    $params[] = intval($_GET['id_staff']);
}

if (!empty($_GET['search'])) {
    $where[] = "oa.nama LIKE ?";
    $params[] = '%' . sanitize($_GET['search']) . '%';
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = getPaginationOffset($page, $perPage);

// Get total count
$totalSql = "SELECT COUNT(*) as total FROM laporan_stok ls 
             INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
             $whereClause";
$totalParams = $params;
$total = dbFetchOne($totalSql, $totalParams)['total'];
$totalPages = ceil($total / $perPage);

// Get laporan stok list
$sql = "SELECT ls.*, oa.nama as nama_obat, oa.kategori, u.name as nama_staff 
        FROM laporan_stok ls 
        INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
        INNER JOIN users u ON ls.id_staff = u.id 
        $whereClause 
        ORDER BY ls.tanggal DESC, ls.created_at DESC 
        LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;

$laporanStok = dbFetchAll($sql, $params);

// Get staff list for filter
$staffList = dbFetchAll("SELECT id, name FROM users WHERE role IN ('staff', 'admin') ORDER BY name");

// Handle cetak
if (isset($_GET['cetak'])) {
    $tanggalAwal = !empty($_GET['tanggal_awal']) ? sanitize($_GET['tanggal_awal']) : date('Y-m-01');
    $tanggalAkhir = !empty($_GET['tanggal_akhir']) ? sanitize($_GET['tanggal_akhir']) : date('Y-m-t');
    
    $cetakWhere = ["DATE(ls.tanggal) >= ?", "DATE(ls.tanggal) <= ?"];
    $cetakParams = [$tanggalAwal, $tanggalAkhir];
    
    if (!empty($_GET['id_staff'])) {
        $cetakWhere[] = "ls.id_staff = ?";
        $cetakParams[] = intval($_GET['id_staff']);
    }
    
    $cetakSql = "SELECT ls.*, oa.nama as nama_obat, oa.kategori, u.name as nama_staff 
                 FROM laporan_stok ls 
                 INNER JOIN obat_alkes oa ON ls.id_obat = oa.id 
                 INNER JOIN users u ON ls.id_staff = u.id 
                 WHERE " . implode(' AND ', $cetakWhere) . " 
                 ORDER BY ls.tanggal DESC";
    
    $laporanCetak = dbFetchAll($cetakSql, $cetakParams);
    
    include __DIR__ . '/../../views/owner/laporan/cetak.php';
    exit;
}

include __DIR__ . '/../../views/owner/laporan/index.php';

