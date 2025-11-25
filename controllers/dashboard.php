<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/database.php';

requireAuth();

$user = currentUser();

if ($user['role'] === 'owner') {
    // Owner dashboard
    $totalObat = dbFetchOne("SELECT COUNT(*) as total FROM obat_alkes")['total'];
    $totalStok = dbFetchOne("SELECT SUM(stok) as total FROM obat_alkes")['total'] ?? 0;
    $stokMenipis = dbFetchOne("SELECT COUNT(*) as total FROM obat_alkes WHERE stok < 10")['total'];
    $laporanBaru = dbFetchOne("SELECT COUNT(*) as total FROM laporan_stok WHERE DATE(created_at) = CURDATE()")['total'];
    
    $pageTitle = 'Dashboard Owner';
    include __DIR__ . '/../views/owner/dashboard.php';
} else {
    // Staff dashboard
    $totalObat = dbFetchOne("SELECT COUNT(*) as total FROM obat_alkes")['total'];
    $stokMenipis = dbFetchOne("SELECT COUNT(*) as total FROM obat_alkes WHERE stok < 10")['total'];
    $laporanHariIni = dbFetchOne(
        "SELECT COUNT(*) as total FROM laporan_stok WHERE id_staff = ? AND DATE(created_at) = CURDATE()",
        [$user['id']]
    )['total'];
    
    $pageTitle = 'Dashboard Staff';
    include __DIR__ . '/../views/staff/dashboard.php';
}

