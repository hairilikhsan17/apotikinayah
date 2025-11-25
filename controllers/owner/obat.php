<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

requireRole('owner');

$user = currentUser();
$pageTitle = 'Manajemen Obat/Alkes';
$error = getFlash('error');
$success = getFlash('success');

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    try {
        if ($_POST['action'] === 'create') {
            $nama = sanitize($_POST['nama'] ?? '');
            $kategori = sanitize($_POST['kategori'] ?? '');
            $stok = intval($_POST['stok'] ?? 0);
            $kadaluarsa = !empty($_POST['kadaluarsa']) ? sanitize($_POST['kadaluarsa']) : null;
            $supplier = !empty($_POST['supplier']) ? sanitize($_POST['supplier']) : null;
            $satuan = !empty($_POST['satuan']) ? sanitize($_POST['satuan']) : null;
            $lokasi = !empty($_POST['lokasi']) ? sanitize($_POST['lokasi']) : null;
            $keterangan = !empty($_POST['keterangan']) ? sanitize($_POST['keterangan']) : null;
            
            if (empty($nama) || empty($kategori)) {
                throw new Exception('Nama dan kategori harus diisi.');
            }
            
            if (!in_array($kategori, ['Obat', 'Alkes'])) {
                throw new Exception('Kategori tidak valid.');
            }
            
            $id = dbInsert(
                "INSERT INTO obat_alkes (nama, kategori, stok, kadaluarsa, supplier, satuan, lokasi, keterangan, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())",
                [$nama, $kategori, $stok, $kadaluarsa, $supplier, $satuan, $lokasi, $keterangan]
            );
            
            $obat = dbFetchOne("SELECT * FROM obat_alkes WHERE id = ?", [$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Data berhasil ditambahkan.',
                'data' => $obat
            ]);
            exit;
        }
        
        if ($_POST['action'] === 'update') {
            $id = intval($_POST['id'] ?? 0);
            $nama = sanitize($_POST['nama'] ?? '');
            $kategori = sanitize($_POST['kategori'] ?? '');
            $stok = intval($_POST['stok'] ?? 0);
            $kadaluarsa = !empty($_POST['kadaluarsa']) ? sanitize($_POST['kadaluarsa']) : null;
            $supplier = !empty($_POST['supplier']) ? sanitize($_POST['supplier']) : null;
            $satuan = !empty($_POST['satuan']) ? sanitize($_POST['satuan']) : null;
            $lokasi = !empty($_POST['lokasi']) ? sanitize($_POST['lokasi']) : null;
            $keterangan = !empty($_POST['keterangan']) ? sanitize($_POST['keterangan']) : null;
            
            if (empty($nama) || empty($kategori)) {
                throw new Exception('Nama dan kategori harus diisi.');
            }
            
            dbExecute(
                "UPDATE obat_alkes SET nama = ?, kategori = ?, stok = ?, kadaluarsa = ?, supplier = ?, satuan = ?, lokasi = ?, keterangan = ?, updated_at = NOW() WHERE id = ?",
                [$nama, $kategori, $stok, $kadaluarsa, $supplier, $satuan, $lokasi, $keterangan, $id]
            );
            
            $obat = dbFetchOne("SELECT * FROM obat_alkes WHERE id = ?", [$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Data berhasil diperbarui.',
                'data' => $obat
            ]);
            exit;
        }
        
        if ($_POST['action'] === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            
            dbExecute("DELETE FROM obat_alkes WHERE id = ?", [$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Data berhasil dihapus.'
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
    $obat = dbFetchOne("SELECT * FROM obat_alkes WHERE id = ?", [$id]);
    echo json_encode($obat);
    exit;
}

// Get pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = getPaginationOffset($page, $perPage);

// Get total count
$total = dbFetchOne("SELECT COUNT(*) as total FROM obat_alkes")['total'];
$totalPages = ceil($total / $perPage);

// Get obat alkes list
$obatAlkes = dbFetchAll(
    "SELECT * FROM obat_alkes ORDER BY created_at DESC LIMIT ? OFFSET ?",
    [$perPage, $offset]
);

include __DIR__ . '/../../views/owner/obat/index.php';

