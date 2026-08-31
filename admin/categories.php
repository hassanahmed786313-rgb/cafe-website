<?php
// Protect this admin page so only authenticated administrators can access it.
require_once __DIR__ . '/../includes/auth.php';

// Load the database connection helper.
require_once __DIR__ . '/../config/database.php';

// Load shared helper functions such as CSRF protection, flash messages, and output escaping.
require_once __DIR__ . '/../includes/functions.php';

// Generate a CSRF token for the category delete forms.
$csrfToken = generateCsrfToken();

try {
    // Open a connection to the café database.
    $pdo = getDbConnection();

    // Retrieve all categories, with the newest categories displayed first.
    $stmt = $pdo->prepare('SELECT * FROM categories ORDER BY created_at DESC');
    $stmt->execute();
    $categories = $stmt->fetchAll();

} catch (PDOException $e) {
    // Keep the page usable if the database query fails.
    // The actual database error is intentionally not shown to the user.
    $categories = [];
}

// Retrieve and clear any success message stored in the session.
$message = flash('success_message');

// Retrieve and clear any error message stored in the session.
$errorMessage = flash('error_message');

// Set the page title used by the shared website header.
$pageTitle = 'Categories';

// Load the shared website header.
include __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <div class="container-fluid">
        <div class="row g-0">

            <!-- Admin sidebar containing navigation links for the management area. -->
            <aside class="col-lg-3 admin-sidebar">

                <!-- Café Aurora brand link that returns to the admin dashboard. -->
                <a href="<?= url('admin/dashboard.php') ?>" class="brand">Café Aurora</a>

                <!-- Mobile button used to show or hide the admin navigation menu. -->
                <button
                    type="button"
                    class="admin-nav-toggle"
                    id="adminNavToggle"
                    aria-expanded="false"
                    aria-controls="adminNavLinks"
                >
                    <i class="bi bi-list"></i> Menu
                </button>

                <!-- Main admin navigation links. -->
                <nav class="nav flex-column" id="adminNavLinks">
                    <a class="nav-link" href="<?= url('admin/dashboard.php') ?>">Dashboard</a>
                    <a class="nav-link active" href="<?= url('admin/categories.php') ?>">Categories</a>
                    <a class="nav-link" href="<?= url('admin/menu-items.php') ?>">Menu Items</a>
                    <a class="nav-link" href="<?= url('admin/orders.php') ?>">Orders</a>
                    <a class="nav-link" href="<?= url('admin/messages.php') ?>">Messages</a>
                    <a class="nav-link" href="<?= url('admin/logout.php') ?>">Logout</a>
                    <a class="nav-link" href="<?= url('index.php') ?>" target="_blank">View Website</a>
                </nav>
            </aside>

            <!-- Main category management content. -->
            <main class="col-lg-9 admin-main">

                <!-- Page heading and button for creating a new category. -->
                <div class="page-header">
                    <div>
                        <p class="text-uppercase text-warning fw-bold mb-1">Manage</p>
                        <h1 class="section-title mb-0">Categories</h1>
                    </div>

                    <!-- Open the form used to add a new category. -->
                    <a
                        href="<?= url('admin/add-category.php') ?>"
                        class="btn btn-primary-custom"
                    >
                        Add Category
                    </a>
                </div>

                <!-- Display a successful category operation message when available. -->
                <?php if ($message): ?>
                    <div class="alert alert-success alert-box mb-3">
                        <?= e($message); ?>
                    </div>
                <?php endif; ?>

                <!-- Display an error message when a category operation fails. -->
                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger alert-box mb-3">
                        <?= e($errorMessage); ?>
                    </div>
                <?php endif; ?>

                <!-- Category table containing all existing categories and their actions. -->
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">

                            <!-- Table headings describing each category field and available actions. -->
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Show a message when there are no categories in the database. -->
                                <?php if (empty($categories)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            No categories found.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <!-- Display each category as a separate table row. -->
                                    <?php foreach ($categories as $category): ?>
                                        <tr>

                                            <!-- Display the category ID as an integer. -->
                                            <td><?= (int) $category['id']; ?></td>

                                            <!-- Escape the category name before displaying it. -->
                                            <td><?= e($category['name']); ?></td>

                                            <!-- Display the category creation date safely. -->
                                            <td><?= e($category['created_at']); ?></td>

                                            <td>
                                                <div class="d-flex gap-2">

                                                    <!-- Link to edit the selected category. -->
                                                    <a
                                                        href="<?= e(url('admin/edit-category.php?id=' . (int) $category['id'])); ?>"
                                                        class="btn btn-sm btn-outline-dark"
                                                    >
                                                        Edit
                                                    </a>

                                                    <!-- Form used to securely submit the category deletion request. -->
                                                    <form
                                                        method="POST"
                                                        action="<?= url('admin/delete-category.php') ?>"
                                                        onsubmit="return confirm('Delete this category?');"
                                                    >
                                                        <!-- CSRF token protects the delete request from unauthorized submissions. -->
                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= e($csrfToken); ?>"
                                                        >

                                                        <!-- Send the selected category ID to the delete handler. -->
                                                        <input
                                                            type="hidden"
                                                            name="id"
                                                            value="<?= (int) $category['id']; ?>"
                                                        >

                                                        <!-- Submit the category deletion request. -->
                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                        >
                                                            Delete
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>
</div>

<?php
// Load the shared website footer and JavaScript files.
include __DIR__ . '/../includes/footer.php';
?>
