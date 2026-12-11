<?php

// Application configuration

define('APP_NAME', 'Online Wedding Planning System');

define('BASE_URL', '/wedding_management/public/');
define('APP_URL', '/wedding_management/');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

// Set timezone
date_default_timezone_set('Africa/Kigali');

?>