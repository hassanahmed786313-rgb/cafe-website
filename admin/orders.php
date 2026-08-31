<?php
/**
 * Admin: order list page. Shows every order submitted via the public
 * order form (order.php), newest first, with a delete action per row.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$csrfToken = generateCsrfToken();

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT id, name, phone, items_wanted, notes, created_at FROM orders ORDER BY created_at DESC');
    $stmt->execute();
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
}

$message = flash('success_message');
$errorMessage = flash('error_message');

$pageTitle = 'Orders';
include __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <div class="container-fluid">
        <div class="row g-0">
            <aside class="col-lg-3 admin-sidebar">
                <a href="<?= url('admin/dashboard.php') ?>" class="brand">Café Aurora</a>
                <button type="button" class="admin-nav-toggle" id="adminNavToggle" aria-expanded="false" aria-controls="adminNavLinks">
                    <i class="bi bi-list"></i> Menu
                </button>
                <nav class="nav flex-column" id="adminNavLinks">
                    <a class="nav-link" href="<?= url('admin/dashboard.php') ?>">Dashboard</a>
                    <a class="nav-link" href="<?= url('admin/categories.php') ?>">Categories</a>
                    <a class="nav-link" href="<?= url('admin/menu-items.php') ?>">Menu Items</a>
                    <a class="nav-link active" href="<?= url('admin/orders.php') ?>">Orders</a>
                    <a class="nav-link" href="<?= url('admin/messages.php') ?>">Messages</a>
                    <a class="nav-link" href="<?= url('admin/logout.php') ?>">Logout</a>
                </nav>
            </aside>

            <main class="col-lg-9 admin-main">
                <div class="page-header">
                    <div>
                        <p class="text-uppercase text-warning fw-bold mb-1">Admin</p>
                        <h1 class="section-title mb-0">Orders</h1>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success alert-box mb-3"><?= e($message); ?></div>
                <?php endif; ?>

                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger alert-box mb-3"><?= e($errorMessage); ?></div>
                <?php endif; ?>

                <?php if (empty($orders)): ?>
                    <div class="alert alert-info alert-box">
                        No orders yet.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Items Wanted</th>
                                    <th>Notes</th>
                                    <th>Date</th>
                                    <th class="text-center" style="width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><strong><?= e($order['name']); ?></strong></td>
                                        <td><?= e($order['phone']); ?></td>
                                        <td>
                                            <small><?= nl2br(e($order['items_wanted'])); ?></small>
                                        </td>
                                        <td>
                                            <small><?= $order['notes'] ? nl2br(e($order['notes'])) : '-'; ?></small>
                                        </td>
                                        <td>
                                            <small><?= e(date('M d, Y g:i A', strtotime($order['created_at']))); ?></small>
                                        </td>
                                        <td class="text-center">
                                            <form method="POST" action="<?= url('admin/delete-order.php') ?>" style="display: inline;">
                                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                                                <input type="hidden" name="id" value="<?= (int) $order['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
