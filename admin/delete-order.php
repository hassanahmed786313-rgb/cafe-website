<?php
/**
 * Admin: deletes a single order (POST only, CSRF-protected).
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/orders.php');
}

if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
    setFlash('error_message', 'Invalid form request.');
    redirect('/admin/orders.php');
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    setFlash('error_message', 'Invalid order selected.');
    redirect('/admin/orders.php');
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('DELETE FROM orders WHERE id = :id');
    $stmt->execute([':id' => $id]);

    setFlash('success_message', 'Order deleted successfully.');
    redirect('/admin/orders.php');
} catch (PDOException $e) {
    setFlash('error_message', 'Unable to delete order right now.');
    redirect('/admin/orders.php');
}
