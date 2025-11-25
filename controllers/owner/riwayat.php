<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

requireRole('owner');

$user = currentUser();
$pageTitle = 'Riwayat Aktivitas';
$error = getFlash('error');
$success = getFlash('success');

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    try {
        if ($_POST['action'] === 'update') {
            $id = intval($_POST['id'] ?? 0);
            $id_staff = intval($_POST['id_staff'] ?? 0);
            $id_obat = intval($_POST['id_obat'] ?? 0);
            $jenis_aksi = sanitize($_POST['jenis_aksi'] ?? '');
            $tanggal = sanitize($_POST['tanggal'] ?? '');
            $keterangan = !empty($_POST['keterangan']) ? sanitize($_POST['keterangan']) : null;
            
            if (empty($id_staff) || empty($id_obat) || empty($jenis_aksi) || empty($tanggal)) {
                throw new Exception('Semua field wajib harus diisi.');
            }
            
            if (!in_array($jenis_aksi, ['tambah', 'update', 'hapus'])) {
                throw new Exception('Jenis aksi tidak valid.');
            }
            
            dbExecute(
                "UPDATE riwayat_aktivitas SET id_staff = ?, id_obat = ?, jenis_aksi = ?, tanggal = ?, keterangan = ?, updated_at = NOW() WHERE id = ?",
                [$id_staff, $id_obat, $jenis_aksi, $tanggal, $keterangan, $id]
            );
            
            $riwayat = dbFetchOne(
                "SELECT r.*, u.name as nama_staff, oa.nama as nama_obat 
                 FROM riwayat_aktivitas r 
                 INNER JOIN users u ON r.id_staff = u.id 
                 INNER JOIN obat_alkes oa ON r.id_obat = oa.id 
                 WHERE r.id = ?",
                [$id]
            );
            
            echo json_encode([
                'success' => true,
                'message' => 'Riwayat aktivitas berhasil diperbarui.',
                'data' => $riwayat
            ]);
            exit;
        }
        
        if ($_POST['action'] === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            
            dbExecute("DELETE FROM riwayat_aktivitas WHERE id = ?", [$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Riwayat aktivitas berhasil dihapus.'
            ]);
            exit;
        }
    } catch (Exception $e) {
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
    $riwayat = dbFetchOne(
        "SELECT r.*, u.name as nama_staff, oa.nama as nama_obat 
         FROM riwayat_aktivitas r 
         INNER JOIN users u ON r.id_staff = u.id 
         INNER JOIN obat_alkes oa ON r.id_obat = oa.id 
         WHERE r.id = ?",
        [$id]
    );
    echo json_encode($riwayat);
    exit;
}

// Build query
$where = [];
$params = [];

if (!empty($_GET['id_staff'])) {
    $where[] = "r.id_staff = ?";
    $params[] = intval($_GET['id_staff']);
}

if (!empty($_GET['tanggal_awal'])) {
    $where[] = "DATE(r.tanggal) >= ?";
    $params[] = sanitize($_GET['tanggal_awal']);
}

if (!empty($_GET['tanggal_akhir'])) {
    $where[] = "DATE(r.tanggal) <= ?";
    $params[] = sanitize($_GET['tanggal_akhir']);
}

if (!empty($_GET['jenis_aksi'])) {
    $where[] = "r.jenis_aksi = ?";
    $params[] = sanitize($_GET['jenis_aksi']);
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = getPaginationOffset($page, $perPage);

// Get total count
$totalSql = "SELECT COUNT(*) as total FROM riwayat_aktivitas r $whereClause";
$total = dbFetchOne($totalSql, $params)['total'];
$totalPages = ceil($total / $perPage);

// Get riwayat aktivitas list
$sql = "SELECT r.*, u.name as nama_staff, oa.nama as nama_obat 
        FROM riwayat_aktivitas r 
        INNER JOIN users u ON r.id_staff = u.id 
        INNER JOIN obat_alkes oa ON r.id_obat = oa.id 
        $whereClause 
        ORDER BY r.tanggal DESC 
        LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;

$riwayatAktivitas = dbFetchAll($sql, $params);

// Get staff list for filter
$staffList = dbFetchAll("SELECT id, name FROM users WHERE role IN ('staff', 'admin') ORDER BY name");

// Get obat alkes list for edit
$obatAlkes = dbFetchAll("SELECT id, nama FROM obat_alkes ORDER BY nama");

include __DIR__ . '/../../views/owner/riwayat/index.php';

