<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

/*
 * Only allow POST requests.
 */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/categories.php');
}

/*
 * Verify CSRF token.
 */
if (
    !isset($_POST['csrf_token']) ||
    !verifyCsrfToken($_POST['csrf_token'])
) {
    setFlash('error_message', 'Invalid form request.');
    redirect('/admin/categories.php');
}

/*
 * Validate category ID.
 */
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    setFlash('error_message', 'Invalid category selected.');
    redirect('/admin/categories.php');
}

try {
    $pdo = getDbConnection();

    /*
     * Check whether this category is being used
     * by any menu items before deleting it.
     */
    $checkStmt = $pdo->prepare(
        'SELECT COUNT(*)
         FROM menu_items
         WHERE category_id = :id'
    );

    $checkStmt->execute([
        ':id' => $id
    ]);

    $usedCount = (int) $checkStmt->fetchColumn();

    if ($usedCount > 0) {
        setFlash(
            'error_message',
            'This category is currently in use by one or more menu items. Please reassign or remove those menu items before deleting the category.'
        );

        redirect('/admin/categories.php');
    }

    /*
     * Delete the category.
     */
    $deleteStmt = $pdo->prepare(
        'DELETE FROM categories WHERE id = :id'
    );

    $deleteStmt->execute([
        ':id' => $id
    ]);

    /*
     * Make sure a real category was deleted.
     */
    if ($deleteStmt->rowCount() === 0) {
        setFlash(
            'error_message',
            'Category not found or already deleted.'
        );

        redirect('/admin/categories.php');
    }

    setFlash(
        'success_message',
        'Category deleted successfully.'
    );

    redirect('/admin/categories.php');

} catch (PDOException $e) {

    setFlash(
        'error_message',
        'Unable to delete category due to a database error.'
    );

    redirect('/admin/categories.php');
}
