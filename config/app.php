<?php
// Application Configuration
define('APP_NAME', 'Apotik Joki');
define('APP_URL', 'http://localhost/apotikjoki');
define('APP_TIMEZONE', 'Asia/Jakarta');

// Paths
define('BASE_PATH', dirname(__DIR__));
define('VIEWS_PATH', BASE_PATH . '/views');
define('CONTROLLERS_PATH', BASE_PATH . '/controllers');
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('UPLOAD_PATH', BASE_PATH . '/storage/photos');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Timezone
date_default_timezone_set(APP_TIMEZONE);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

