<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/menu-items.php');
}

if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
    setFlash('error_message', 'Invalid form request.');
    redirect('/admin/menu-items.php');
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    setFlash('error_message', 'Invalid menu item selected.');
    redirect('/admin/menu-items.php');
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT image FROM menu_items WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();

    if (!$item) {
        setFlash('error_message', 'Menu item not found.');
        redirect('/admin/menu-items.php');
    }

    $deleteStmt = $pdo->prepare('DELETE FROM menu_items WHERE id = :id');
    $deleteStmt->execute([':id' => $id]);

    if (!empty($item['image'])) {
        deleteImageFile($item['image']);
    }

    setFlash('success_message', 'Menu item deleted successfully.');
    redirect('/admin/menu-items.php');
} catch (PDOException $e) {
    setFlash('error_message', 'Unable to delete menu item right now.');
    redirect('/admin/menu-items.php');
}
