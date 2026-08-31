
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errors = [];

if ($id <= 0) {
    setFlash('error_message', 'Invalid category selected.');
    redirect('/admin/categories.php');
}

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare(
        'SELECT * FROM categories WHERE id = :id LIMIT 1'
    );
    $stmt->execute([
        ':id' => $id
    ]);

    $category = $stmt->fetch();

    if (!$category) {
        setFlash('error_message', 'Category not found.');
        redirect('/admin/categories.php');
    }
} catch (PDOException $e) {
    setFlash('error_message', 'Unable to load category.');
    redirect('/admin/categories.php');
}

$csrfToken = generateCsrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !verifyCsrfToken($_POST['csrf_token'])
    ) {
        $errors[] = 'Invalid form request. Please try again.';
    } else {

        $name = trim((string) ($_POST['name'] ?? ''));

        if ($name === '') {
            $errors[] = 'Category name is required.';
        } elseif (strlen($name) > 100) {
            $errors[] = 'Category name must be 100 characters or less.';
        }

        /*
         * Check for duplicate category names.
         * The current category is excluded from the check.
         */
        if (empty($errors)) {
            try {
                $dupStmt = $pdo->prepare(
                    'SELECT COUNT(*)
                     FROM categories
                     WHERE LOWER(name) = LOWER(:name)
                     AND id != :id'
                );

                $dupStmt->execute([
                    ':name' => $name,
                    ':id' => $id
                ]);

                if ((int) $dupStmt->fetchColumn() > 0) {
                    $errors[] = 'A category with this name already exists.';
                }

            } catch (PDOException $e) {
                $errors[] = 'Unable to validate category name right now.';
            }
        }

        /*
         * Update category if all validation checks pass.
         */
        if (empty($errors)) {
            try {
                $updateStmt = $pdo->prepare(
                    'UPDATE categories
                     SET name = :name
                     WHERE id = :id'
                );

                $updateStmt->execute([
                    ':name' => $name,
                    ':id' => $id
                ]);

                setFlash(
                    'success_message',
                    'Category updated successfully.'
                );

                redirect('/admin/categories.php');

            } catch (PDOException $e) {
                $errors[] = 'Unable to update category.';
            }
        }
    }
}

$pageTitle = 'Edit Category';
include __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <div class="container-fluid">
        <div class="row g-0">

            <aside class="col-lg-3 admin-sidebar">

                <a
                    href="<?= url('admin/dashboard.php') ?>"
                    class="brand"
                >
                    Café Aurora
                </a>

                <button
                    type="button"
                    class="admin-nav-toggle"
                    id="adminNavToggle"
                    aria-expanded="false"
                    aria-controls="adminNavLinks"
                >
                    <i class="bi bi-list"></i> Menu
                </button>

                <nav class="nav flex-column" id="adminNavLinks">

                    <a
                        class="nav-link"
                        href="<?= url('admin/dashboard.php') ?>"
                    >
                        Dashboard
                    </a>

                    <a
                        class="nav-link active"
                        href="<?= url('admin/categories.php') ?>"
                    >
                        Categories
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('admin/menu-items.php') ?>"
                    >
                        Menu Items
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('admin/orders.php') ?>"
                    >
                        Orders
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('admin/messages.php') ?>"
                    >
                        Messages
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('admin/logout.php') ?>"
                    >
                        Logout
                    </a>

                </nav>
            </aside>

            <main class="col-lg-9 admin-main">

                <div class="page-header">

                    <div>
                        <p class="text-uppercase text-warning fw-bold mb-1">
                            Edit
                        </p>

                        <h1 class="section-title mb-0">
                            Category
                        </h1>
                    </div>

                    <a
                        href="<?= url('admin/categories.php') ?>"
                        class="btn btn-outline-dark"
                    >
                        Back
                    </a>

                </div>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger alert-box mb-3">
                        <ul class="mb-0">

                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?= e($error); ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>
                    </div>

                <?php endif; ?>

                <form method="POST" class="category-form">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($csrfToken); ?>"
                    >

                    <div class="mb-3">

                        <label
                            for="name"
                            class="form-label"
                        >
                            Category Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            maxlength="100"
                            value="<?= e($category['name']); ?>"
                            required
                        >

                    </div>

                    <div class="d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-primary-custom"
                        >
                            Update
                        </button>

                        <a
                            href="<?= url('admin/categories.php') ?>"
                            class="btn btn-outline-dark"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </main>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
