<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';

// Destroy session
session_destroy();
session_start();

setFlash('success', 'Anda telah logout.');
redirect(base_url('login.php'));

