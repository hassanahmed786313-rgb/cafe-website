
<?php
// Load the admin authentication helper to ensure only logged-in administrators can access this area.
require_once __DIR__ . '/../includes/auth.php';

// Redirect authenticated administrators to the main admin dashboard.
redirect('/admin/dashboard.php');

