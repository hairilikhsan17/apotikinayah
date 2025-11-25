<?php
// Helper Functions

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Get base URL
 */
function base_url($path = '') {
    return APP_URL . ($path ? '/' . ltrim($path, '/') : '');
}

/**
 * Get asset URL
 */
function asset($path) {
    return base_url('assets/' . ltrim($path, '/'));
}

/**
 * Escape HTML output
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Get old input value (for form validation)
 */
function old($key, $default = '') {
    return isset($_SESSION['old_input'][$key]) ? $_SESSION['old_input'][$key] : $default;
}

/**
 * Set flash message
 */
function setFlash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

/**
 * Get and clear flash message
 */
function getFlash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

/**
 * Check if user is authenticated
 */
function isAuthenticated() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user']);
}

/**
 * Get current user
 */
function currentUser() {
    return $_SESSION['user'] ?? null;
}

/**
 * Check if user has specific role
 */
function hasRole($role) {
    $user = currentUser();
    return $user && $user['role'] === $role;
}

/**
 * Require authentication
 */
function requireAuth() {
    if (!isAuthenticated()) {
        setFlash('error', 'Silakan login terlebih dahulu.');
        redirect(base_url('login.php'));
    }
    
    // Double check is_active untuk keamanan
    require_once __DIR__ . '/database.php';
    $user = currentUser();
    $userData = dbFetchOne("SELECT is_active FROM users WHERE id = ?", [$user['id']]);
    if (!$userData || !$userData['is_active']) {
        session_destroy();
        session_start();
        setFlash('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.');
        redirect(base_url('login.php'));
    }
}

/**
 * Require specific role
 */
function requireRole($role) {
    requireAuth();
    if (!hasRole($role)) {
        setFlash('error', 'Akses ditolak.');
        redirect(base_url('dashboard.php'));
    }
}

/**
 * Format date
 */
function formatDate($date, $format = 'd/m/Y') {
    if (empty($date)) return '-';
    return date($format, strtotime($date));
}

/**
 * Format datetime
 */
function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    if (empty($datetime)) return '-';
    return date($format, strtotime($datetime));
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Get pagination offset
 */
function getPaginationOffset($page, $perPage = 10) {
    return ($page - 1) * $perPage;
}

/**
 * Sanitize input
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

