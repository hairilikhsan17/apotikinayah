<?php
// Main Entry Point
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/database.php';

// Get the requested path
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$path = str_replace(dirname($scriptName), '', parse_url($requestUri, PHP_URL_PATH));
$path = trim($path, '/');

// Route handling
$routes = [
    '' => 'redirect:login.php',
    'login.php' => 'auth/login.php',
    'register.php' => 'auth/register.php',
    'logout.php' => 'auth/logout.php',
    'dashboard.php' => 'dashboard.php',
    'owner/obat.php' => 'owner/obat.php',
    'owner/staff.php' => 'owner/staff.php',
    'owner/laporan.php' => 'owner/laporan.php',
    'owner/riwayat.php' => 'owner/riwayat.php',
    'owner/profil.php' => 'owner/profil.php',
    'staff/obat.php' => 'staff/obat.php',
    'staff/laporan.php' => 'staff/laporan.php',
    'staff/riwayat.php' => 'staff/riwayat.php',
    'staff/profil.php' => 'staff/profil.php',
];

// Handle root path
if (empty($path) || $path === 'index.php') {
    redirect(base_url('login.php'));
    exit;
}

// Check if route exists
if (isset($routes[$path])) {
    $route = $routes[$path];
    
    if (strpos($route, 'redirect:') === 0) {
        $redirectPath = substr($route, 9);
        redirect(base_url($redirectPath));
        exit;
    }
    
    $filePath = __DIR__ . '/controllers/' . $route;
    if (file_exists($filePath)) {
        require_once $filePath;
    } else {
        http_response_code(404);
        die('Page not found');
    }
} else {
    http_response_code(404);
    die('Page not found');
}

