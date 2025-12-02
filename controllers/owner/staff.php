<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

requireRole('owner');

$user = currentUser();
$pageTitle = 'Manajemen Staff';
$error = getFlash('error');
$success = getFlash('success');

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    try {
        if ($_POST['action'] === 'create') {
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = sanitize($_POST['role'] ?? 'staff');
            $keterangan = sanitize($_POST['keterangan'] ?? '');
            $is_active = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 1 : 1;
            
            if (empty($name) || empty($email) || empty($password)) {
                throw new Exception('Nama, email, dan password harus diisi.');
            }
            
            if (!isValidEmail($email)) {
                throw new Exception('Format email tidak valid.');
            }
            
            $existing = dbFetchOne("SELECT id FROM users WHERE email = ?", [$email]);
            if ($existing) {
                throw new Exception('Email sudah terdaftar.');
            }
            
            if (!in_array($role, ['staff', 'admin', 'owner'])) {
                throw new Exception('Role tidak valid.');
            }
            
            $hashedPassword = hashPassword($password);
            
            $id = dbInsert(
                "INSERT INTO users (name, email, password, role, keterangan, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())",
                [$name, $email, $hashedPassword, $role, $keterangan, $is_active]
            );
            
            $staff = dbFetchOne("SELECT id, name, email, role, keterangan, is_active, photo, created_at FROM users WHERE id = ?", [$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Staff berhasil ditambahkan.',
                'data' => $staff
            ]);
            exit;
        }
        
        if ($_POST['action'] === 'update') {
            $id = intval($_POST['id'] ?? 0);
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $role = sanitize($_POST['role'] ?? 'staff');
            $keterangan = sanitize($_POST['keterangan'] ?? '');
            $is_active = isset($_POST['is_active']) && $_POST['is_active'] == '1' ? 1 : 0;
            
            if (empty($name) || empty($email)) {
                throw new Exception('Nama dan email harus diisi.');
            }
            
            $existing = dbFetchOne("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $id]);
            if ($existing) {
                throw new Exception('Email sudah terdaftar.');
            }
            
            $updateData = [$name, $email, $role, $keterangan, $is_active, $id];
            $sql = "UPDATE users SET name = ?, email = ?, role = ?, keterangan = ?, is_active = ?, updated_at = NOW() WHERE id = ?";
            
            dbExecute($sql, $updateData);
            
            $staff = dbFetchOne("SELECT id, name, email, role, keterangan, is_active, photo, created_at FROM users WHERE id = ?", [$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Staff berhasil diperbarui.',
                'data' => $staff
            ]);
            exit;
        }
        
        if ($_POST['action'] === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            
            $staff = dbFetchOne("SELECT * FROM users WHERE id = ?", [$id]);
            if ($staff && $staff['role'] === 'owner' && $staff['id'] == $user['id']) {
                throw new Exception('Tidak dapat menghapus akun owner sendiri.');
            }
            
            dbExecute("DELETE FROM users WHERE id = ?", [$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Staff berhasil dihapus.'
            ]);
            exit;
        }
        
        if ($_POST['action'] === 'update-password') {
            $id = intval($_POST['id'] ?? 0);
            $password = $_POST['password'] ?? '';
            
            if (empty($password) || strlen($password) < 6) {
                throw new Exception('Password minimal 6 karakter.');
            }
            
            $hashedPassword = hashPassword($password);
            dbExecute("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?", [$hashedPassword, $id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Password staff berhasil diubah.'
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
    $staff = dbFetchOne("SELECT id, name, email, role, keterangan, is_active, photo, created_at FROM users WHERE id = ?", [$id]);
    echo json_encode($staff);
    exit;
}

// Get pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = getPaginationOffset($page, $perPage);

// Get total count
$total = dbFetchOne("SELECT COUNT(*) as total FROM users")['total'];
$totalPages = ceil($total / $perPage);

// Get staff list
$staffList = dbFetchAll(
    "SELECT id, name, email, role, keterangan, is_active, photo, created_at FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?",
    [$perPage, $offset]
);

include __DIR__ . '/../../views/owner/staff/index.php';

