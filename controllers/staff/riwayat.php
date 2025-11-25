<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

requireRole('staff');

$user = currentUser();
$pageTitle = 'Riwayat Aktivitas';
$error = getFlash('error');
$success = getFlash('success');

// Build query
$where = ["r.id_staff = ?"];
$params = [$user['id']];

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

$whereClause = 'WHERE ' . implode(' AND ', $where);

// Get pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = getPaginationOffset($page, $perPage);

// Get total count
$totalSql = "SELECT COUNT(*) as total FROM riwayat_aktivitas r $whereClause";
$total = dbFetchOne($totalSql, $params)['total'];
$totalPages = ceil($total / $perPage);

// Get riwayat aktivitas list
$sql = "SELECT r.*, oa.nama as nama_obat 
        FROM riwayat_aktivitas r 
        INNER JOIN obat_alkes oa ON r.id_obat = oa.id 
        $whereClause 
        ORDER BY r.tanggal DESC 
        LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;

$riwayatAktivitas = dbFetchAll($sql, $params);

include __DIR__ . '/../../views/staff/riwayat/index.php';

