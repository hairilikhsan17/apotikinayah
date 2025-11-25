<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/database.php';

// If already logged in, redirect to dashboard
if (isAuthenticated()) {
    $user = currentUser();
    if ($user['role'] === 'owner') {
        redirect(base_url('dashboard.php'));
    } else {
        redirect(base_url('dashboard.php'));
    }
}

$error = getFlash('error');
$success = getFlash('success');

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    // Validation
    if (empty($email) || empty($password)) {
        setFlash('error', 'Email dan password harus diisi.');
        redirect(base_url('login.php'));
    }
    
    if (!isValidEmail($email)) {
        setFlash('error', 'Format email tidak valid.');
        redirect(base_url('login.php'));
    }
    
    // Check user
    $user = dbFetchOne(
        "SELECT * FROM users WHERE email = ?",
        [$email]
    );
    
    if ($user && verifyPassword($password, $user['password'])) {
        // Check if user is active
        if (!$user['is_active']) {
            setFlash('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.');
            redirect(base_url('login.php'));
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'photo' => $user['photo'],
        ];
        
        // Redirect based on role
        redirect(base_url('dashboard.php'));
    } else {
        setFlash('error', 'Email atau password salah.');
        redirect(base_url('login.php'));
    }
}

// Display login form
$pageTitle = 'Login';
include __DIR__ . '/../../views/auth/login.php';

