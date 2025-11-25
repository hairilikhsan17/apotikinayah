<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

// If already logged in, redirect to dashboard
if (isAuthenticated()) {
    redirect(base_url('dashboard.php'));
}

$error = getFlash('error');
$success = getFlash('success');

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirmation = $_POST['password_confirmation'] ?? '';
    $role = sanitize($_POST['role'] ?? 'staff');
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Nama harus diisi.';
    }
    
    if (empty($email)) {
        $errors[] = 'Email harus diisi.';
    } elseif (!isValidEmail($email)) {
        $errors[] = 'Format email tidak valid.';
    } else {
        // Check if email already exists
        $existing = dbFetchOne("SELECT id FROM users WHERE email = ?", [$email]);
        if ($existing) {
            $errors[] = 'Email sudah terdaftar.';
        }
    }
    
    if (empty($password)) {
        $errors[] = 'Password harus diisi.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    
    if ($password !== $password_confirmation) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }
    
    if (!in_array($role, ['owner', 'staff'])) {
        $errors[] = 'Role tidak valid.';
    }
    
    if (empty($errors)) {
        try {
            $hashedPassword = hashPassword($password);
            
            dbInsert(
                "INSERT INTO users (name, email, password, role, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, 1, NOW(), NOW())",
                [$name, $email, $hashedPassword, $role]
            );
            
            setFlash('success', 'Registrasi berhasil! Silakan login dengan email dan password Anda.');
            redirect(base_url('login.php'));
        } catch (Exception $e) {
            setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
            redirect(base_url('register.php'));
        }
    } else {
        setFlash('error', implode('<br>', $errors));
        redirect(base_url('register.php'));
    }
}

// Display registration form
$pageTitle = 'Register';
include __DIR__ . '/../../views/auth/register.php';

