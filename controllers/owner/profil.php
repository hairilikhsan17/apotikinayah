<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

requireRole('owner');

$user = currentUser();
$pageTitle = 'Profil';
$error = getFlash('error');
$success = getFlash('success');

// Get current user data
$userData = dbFetchOne("SELECT * FROM users WHERE id = ?", [$user['id']]);

// Handle update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    
    if (empty($name) || empty($email)) {
        setFlash('error', 'Nama dan email harus diisi.');
        redirect(base_url('owner/profil.php'));
    }
    
    if (!isValidEmail($email)) {
        setFlash('error', 'Format email tidak valid.');
        redirect(base_url('owner/profil.php'));
    }
    
    $existing = dbFetchOne("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $user['id']]);
    if ($existing) {
        setFlash('error', 'Email sudah terdaftar.');
        redirect(base_url('owner/profil.php'));
    }
    
    // Handle photo upload
    $photo = $userData['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $fileType = $_FILES['photo']['type'];
        
        if (!in_array($fileType, $allowedTypes)) {
            setFlash('error', 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
            redirect(base_url('owner/profil.php'));
        }
        
        // Validate file size (max 2MB)
        if ($_FILES['photo']['size'] > 2097152) {
            setFlash('error', 'Ukuran file terlalu besar. Maksimal 2MB.');
            redirect(base_url('owner/profil.php'));
        }
        
        $uploadDir = UPLOAD_PATH;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Delete old photo
        if ($photo && file_exists($uploadDir . '/' . $photo)) {
            unlink($uploadDir . '/' . $photo);
        }
        
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photoName = time() . '_' . $user['id'] . '.' . $ext;
        $uploadPath = $uploadDir . '/' . $photoName;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
            $photo = $photoName;
        } else {
            setFlash('error', 'Gagal mengupload foto.');
            redirect(base_url('owner/profil.php'));
        }
    }
    
    dbExecute(
        "UPDATE users SET name = ?, email = ?, photo = ?, updated_at = NOW() WHERE id = ?",
        [$name, $email, $photo, $user['id']]
    );
    
    // Update session
    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['email'] = $email;
    $_SESSION['user']['photo'] = $photo;
    
    setFlash('success', 'Profil berhasil diperbarui.');
    redirect(base_url('owner/profil.php'));
}

// Handle update password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update-password') {
    $current_password = $_POST['current_password'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirmation = $_POST['password_confirmation'] ?? '';
    
    if (empty($current_password) || empty($password)) {
        setFlash('error', 'Password saat ini dan password baru harus diisi.');
        redirect(base_url('owner/profil.php'));
    }
    
    if ($password !== $password_confirmation) {
        setFlash('error', 'Konfirmasi password tidak cocok.');
        redirect(base_url('owner/profil.php'));
    }
    
    if (strlen($password) < 6) {
        setFlash('error', 'Password minimal 6 karakter.');
        redirect(base_url('owner/profil.php'));
    }
    
    if (!verifyPassword($current_password, $userData['password'])) {
        setFlash('error', 'Password saat ini tidak sesuai.');
        redirect(base_url('owner/profil.php'));
    }
    
    $hashedPassword = hashPassword($password);
    dbExecute("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?", [$hashedPassword, $user['id']]);
    
    setFlash('success', 'Password berhasil diperbarui.');
    redirect(base_url('owner/profil.php'));
}

// Handle delete photo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete-photo') {
    if ($userData['photo']) {
        $uploadDir = UPLOAD_PATH;
        $photoPath = $uploadDir . '/' . $userData['photo'];
        if (file_exists($photoPath)) {
            unlink($photoPath);
        }
    }
    
    dbExecute("UPDATE users SET photo = NULL, updated_at = NOW() WHERE id = ?", [$user['id']]);
    
    $_SESSION['user']['photo'] = null;
    
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Foto profil berhasil dihapus.']);
        exit;
    }
    
    setFlash('success', 'Foto profil berhasil dihapus.');
    redirect(base_url('owner/profil.php'));
}

include __DIR__ . '/../../views/owner/profil/owner.php';

