<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/messages.php');
}

if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
    setFlash('error_message', 'Invalid form request.');
    redirect('/admin/messages.php');
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    setFlash('error_message', 'Invalid message selected.');
    redirect('/admin/messages.php');
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('DELETE FROM messages WHERE id = :id');
    $stmt->execute([':id' => $id]);

    setFlash('success_message', 'Message deleted successfully.');
    redirect('/admin/messages.php');
} catch (PDOException $e) {
    setFlash('error_message', 'Unable to delete message right now.');
    redirect('/admin/messages.php');
}
