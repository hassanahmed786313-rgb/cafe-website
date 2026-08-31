<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$csrfToken = generateCsrfToken();
$menuItems = [];

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare(
        'SELECT mi.*, c.name AS category_name
         FROM menu_items mi
         INNER JOIN categories c ON c.id = mi.category_id
         ORDER BY mi.created_at DESC'
    );

    $stmt->execute();
    $menuItems = $stmt->fetchAll();

} catch (PDOException $e) {
    $menuItems = [];
}

$message = flash('success_message');
$errorMessage = flash('error_message');

$pageTitle = 'Menu Items';
include __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <div class="container-fluid">
        <div class="row g-0">

            <!-- Admin Sidebar -->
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
                        class="nav-link"
                        href="<?= url('admin/categories.php') ?>"
                    >
                        Categories
                    </a>

                    <a
                        class="nav-link active"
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

                    <a
                        class="nav-link"
                        href="<?= url('index.php') ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        View Website
                    </a>

                </nav>
            </aside>

            <!-- Main Content -->
            <main class="col-lg-9 admin-main">

                <div class="page-header">

                    <div>
                        <p class="text-uppercase text-warning fw-bold mb-1">
                            Manage
                        </p>

                        <h1 class="section-title mb-0">
                            Menu Items
                        </h1>
                    </div>

                    <a
                        href="<?= url('admin/add-menu-item.php') ?>"
                        class="btn btn-primary-custom"
                    >
                        Add Menu Item
                    </a>

                </div>

                <!-- Success Message -->
                <?php if ($message): ?>

                    <div class="alert alert-success alert-box mb-3">
                        <?= e($message); ?>
                    </div>

                <?php endif; ?>

                <!-- Error Message -->
                <?php if ($errorMessage): ?>

                    <div class="alert alert-danger alert-box mb-3">
                        <?= e($errorMessage); ?>
                    </div>

                <?php endif; ?>

                <!-- Menu Items Table -->
                <div class="table-card">

                    <div class="table-responsive">

                        <table class="table table-striped align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($menuItems)): ?>

                                    <tr>
                                        <td
                                            colspan="8"
                                            class="text-center py-4 text-muted"
                                        >
                                            No menu items found.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($menuItems as $item): ?>

                                        <tr>

                                            <!-- ID -->
                                            <td>
                                                <?= (int) $item['id']; ?>
                                            </td>

                                            <!-- Image -->
                                            <td>

                                                <?php if (!empty($item['image'])): ?>

                                                    <img
                                                        src="<?= e(url('uploads/menu/' . $item['image'])); ?>"
                                                        alt="<?= e($item['name']); ?>"
                                                        width="70"
                                                        height="70"
                                                        style="object-fit: cover; border-radius: 12px;"
                                                    >

                                                <?php else: ?>

                                                    <div
                                                        class="bg-light text-muted d-flex align-items-center justify-content-center"
                                                        style="width:70px;height:70px;border-radius:12px;"
                                                    >
                                                        No image
                                                    </div>

                                                <?php endif; ?>

                                            </td>

                                            <!-- Name -->
                                            <td>
                                                <?= e($item['name']); ?>
                                            </td>

                                            <!-- Category -->
                                            <td>
                                                <?= e($item['category_name']); ?>
                                            </td>

                                            <!-- Price -->
                                            <td>
                                                Rs. <?= number_format((float) $item['price'], 2); ?>
                                            </td>

                                            <!-- Status -->
                                            <td>

                                                <?php
                                                $isAvailable = $item['status'] === 'available';
                                                ?>

                                                <span
                                                    class="badge rounded-pill <?= $isAvailable
                                                        ? 'bg-success-subtle text-success'
                                                        : 'bg-secondary-subtle text-secondary'; ?>"
                                                >
                                                    <?= e($item['status']); ?>
                                                </span>

                                            </td>

                                            <!-- Created -->
                                            <td>
                                                <?= e($item['created_at']); ?>
                                            </td>

                                            <!-- Actions -->
                                            <td>

                                                <div class="d-flex gap-2">

                                                    <a
                                                        href="<?= e(url('admin/edit-menu-item.php?id=' . (int) $item['id'])); ?>"
                                                        class="btn btn-sm btn-outline-dark"
                                                    >
                                                        Edit
                                                    </a>

                                                    <form
                                                        method="POST"
                                                        action="<?= url('admin/delete-menu-item.php') ?>"
                                                        onsubmit="return confirm('Delete this menu item?');"
                                                    >

                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= e($csrfToken); ?>"
                                                        >

                                                        <input
                                                            type="hidden"
                                                            name="id"
                                                            value="<?= (int) $item['id']; ?>"
                                                        >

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

<?php include __DIR__ . '/../includes/footer.php'; ?>
