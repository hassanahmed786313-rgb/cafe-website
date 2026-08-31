
<?php

/**
 * Starts the application's secure session if no session is active.
 *
 * The session cookie is configured with HttpOnly and SameSite protections,
 * and HTTPS is detected automatically for the Secure flag.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_name('cafe_website_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Load the database connection and shared helper functions required by the admin area.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

/**
 * Protects all pages that include this file.
 *
 * If the visitor is not authenticated as an administrator, a flash message
 * is created and the visitor is redirected to the admin login page.
 */
if (!isAdminLoggedIn()) {
    setFlash('error_message', 'You must be logged in to access the admin area.');
    header('Location: ' . url('admin/login.php'));
    exit;
}

