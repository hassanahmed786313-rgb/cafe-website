<?php
// Protect this admin page so only authenticated administrators can access it.
require_once __DIR__ . '/../includes/auth.php';

// Load the database connection helper.
require_once __DIR__ . '/../config/database.php';

// Load shared helper functions such as CSRF protection, flash messages, redirects, and escaping.
require_once __DIR__ . '/../includes/functions.php';

// Store validation errors that will be displayed to the administrator.
$errors = [];

// Generate a CSRF token to protect the category creation form.
$csrfToken = generateCsrfToken();

// Process the form only when it is submitted using POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify that the submitted CSRF token is valid.
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        $errors[] = 'Invalid form request. Please try again.';

    } else {

        // Read and clean the category name submitted by the administrator.
        $name = trim((string) ($_POST['name'] ?? ''));

        // Validate that a category name has been entered.
        if ($name === '') {
            $errors[] = 'Category name is required.';

        // Prevent category names longer than the allowed database/form length.
        } elseif (strlen($name) > 100) {
            $errors[] = 'Category name must be 100 characters or less.';
        }

        // Continue with duplicate-name validation only when basic validation passed.
        if (empty($errors)) {
            try {
                // Open a connection to the café database.
                $pdo = getDbConnection();

                // Check whether a category with the same name already exists.
                // LOWER() makes the comparison case-insensitive.
                $dupStmt = $pdo->prepare(
                    'SELECT COUNT(*) FROM categories WHERE LOWER(name) = LOWER(:name)'
                );

                // Bind the category name safely using a prepared statement.
                $dupStmt->execute([':name' => $name]);

                // Prevent duplicate category names from being created.
                if ((int) $dupStmt->fetchColumn() > 0) {
                    $errors[] = 'A category with this name already exists.';
                }

            } catch (PDOException $e) {
                // Show a safe error message without exposing database details.
                $errors[] = 'Unable to validate category name right now.';
            }
        }

        // Insert the new category only when all validation checks have passed.
        if (empty($errors)) {
            try {
                // Prepare the category insert query using a parameterized statement.
                $stmt = $pdo->prepare(
                    'INSERT INTO categories (name) VALUES (:name)'
                );

                // Insert the validated category name safely.
                $stmt->execute([':name' => $name]);

                // Store a success message for the categories page.
                setFlash('success_message', 'Category added successfully.');

                // Return the administrator to the category management page.
                redirect('/admin/categories.php');

            } catch (PDOException $e) {
                // Show a safe error message if the category cannot be inserted.
                $errors[] = 'Unable to add category right now.';
            }
        }
    }
}

// Set the page title used by the shared website header.
$pageTitle = 'Add Category';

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
                </nav>
            </aside>

            <!-- Main category creation area. -->
            <main class="col-lg-9 admin-main">

                <!-- Page heading and link back to the category list. -->
                <div class="page-header">
                    <div>
                        <p class="text-uppercase text-warning fw-bold mb-1">Add</p>
                        <h1 class="section-title mb-0">New Category</h1>
                    </div>

                    <!-- Return to the category management page without saving anything. -->
                    <a
                        href="<?= url('admin/categories.php') ?>"
                        class="btn btn-outline-dark"
                    >
                        Back
                    </a>
                </div>

                <!-- Display validation or database errors when present. -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-box mb-3">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <!-- Escape each error message before displaying it. -->
                                <li><?= e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Category creation form. -->
                <form method="POST" class="category-form">

                    <!-- CSRF token protects the form from unauthorized requests. -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($csrfToken); ?>"
                    >

                    <div class="mb-3">

                        <!-- Label for the category name field. -->
                        <label for="name" class="form-label">Category Name</label>

                        <!-- Input field for entering the new category name. -->
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            maxlength="100"
                            required
                        >
                    </div>

                    <!-- Form action buttons. -->
                    <div class="d-flex gap-2">

                        <!-- Submit the new category. -->
                        <button
                            type="submit"
                            class="btn btn-primary-custom"
                        >
                            Save
                        </button>

                        <!-- Cancel the operation and return to categories. -->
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

<?php
// Load the shared website footer and JavaScript files.
include __DIR__ . '/../includes/footer.php';
?>

