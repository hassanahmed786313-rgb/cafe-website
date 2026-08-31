<?php
// Configure the admin session so the same session settings are used during logout.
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

// Clear all data stored in the current administrator session.
$_SESSION = [];

// Remove the session cookie from the user's browser when cookies are being used.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Completely destroy the current session.
session_destroy();

// Redirect the user back to the admin login page after logging out.
header('Location: ' . url('admin/login.php'));
exit;
