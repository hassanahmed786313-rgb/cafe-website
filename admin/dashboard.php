<?php
// Protect the dashboard so only authenticated administrators can access it.
require_once __DIR__ . '/../includes/auth.php';

// Load the database connection helper for dashboard statistics and recent messages.
require_once __DIR__ . '/../config/database.php';

try {
    // Open a PDO connection to the café database.
    $pdo = getDbConnection();

    // Count the total number of menu categories.
    $totalCategories = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

    // Count all menu items, including both available and unavailable items.
    $totalMenuItems = (int) $pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();

    // Count menu items that are currently available to visitors.
    $availableItems = (int) $pdo->query("SELECT COUNT(*) FROM menu_items WHERE status = 'available'")->fetchColumn();

    // Count menu items that are currently unavailable.
    $unavailableItems = (int) $pdo->query("SELECT COUNT(*) FROM menu_items WHERE status = 'unavailable'")->fetchColumn();

    // Count the total number of contact messages received from visitors.
    $totalMessages = (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();

    // Retrieve the five most recent contact messages for the dashboard activity section.
    $recentMessagesStmt = $pdo->query(
        'SELECT name, subject, created_at FROM messages ORDER BY created_at DESC LIMIT 5'
    );
    $recentMessages = $recentMessagesStmt->fetchAll();

    // Count how many contact messages were received today.
    $messagesTodayStmt = $pdo->query(
        "SELECT COUNT(*) FROM messages WHERE DATE(created_at) = CURDATE()"
    );
    $messagesToday = (int) $messagesTodayStmt->fetchColumn();

    // Count the total number of orders placed by visitors.
    $totalOrders = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();

    // Count how many orders were placed today.
    $ordersTodayStmt = $pdo->query(
        "SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()"
    );
    $ordersToday = (int) $ordersTodayStmt->fetchColumn();

} catch (PDOException $e) {
    // Keep the dashboard usable if the database is temporarily unavailable.
    // Do not expose raw database errors to visitors or administrators.
    $totalCategories = 0;
    $totalMenuItems = 0;
    $availableItems = 0;
    $unavailableItems = 0;
    $totalMessages = 0;
    $recentMessages = [];
    $messagesToday = 0;
    $totalOrders = 0;
    $ordersToday = 0;
}

// Calculate the percentage of menu items that are currently available.
$availablePercent = $totalMenuItems > 0
    ? round(($availableItems / $totalMenuItems) * 100)
    : 0;

// Calculate the average number of menu items per category.
$avgItemsPerCategory = $totalCategories > 0
    ? round($totalMenuItems / $totalCategories, 1)
    : 0;

// Set the page title used by the shared website header.
$pageTitle = 'Dashboard';

// Load the shared website header.
include __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <div class="container-fluid">
        <div class="row g-0">

            <!-- Admin sidebar containing dashboard navigation links. -->
            <aside class="col-lg-3 admin-sidebar">

                <!-- Admin brand link that returns to the dashboard. -->
                <a href="<?= url('admin/dashboard.php') ?>" class="brand">Café Aurora</a>

                <!-- Mobile navigation toggle for the admin menu. -->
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
                    <a class="nav-link active" href="<?= url('admin/dashboard.php') ?>">Dashboard</a>
                    <a class="nav-link" href="<?= url('admin/categories.php') ?>">Categories</a>
                    <a class="nav-link" href="<?= url('admin/menu-items.php') ?>">Menu Items</a>
                    <a class="nav-link" href="<?= url('admin/orders.php') ?>">Orders</a>
                    <a class="nav-link" href="<?= url('admin/messages.php') ?>">Messages</a>
                    <a class="nav-link" href="<?= url('admin/logout.php') ?>">Logout</a>
                    <a class="nav-link" href="<?= url('index.php') ?>" target="_blank">View Website</a>
                </nav>
            </aside>

            <!-- Main dashboard content area. -->
            <main class="col-lg-9 admin-main">

                <!-- Dashboard heading and quick action buttons. -->
                <div class="page-header">
                    <div>
                        <p class="text-uppercase text-warning fw-bold mb-1">Overview</p>
                        <h1 class="section-title mb-0">Dashboard</h1>
                    </div>

                    <!-- Quick links for logging out and viewing the public website. -->
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= url('admin/logout.php') ?>" class="btn btn-outline-dark">Logout</a>
                        <a href="<?= url('index.php') ?>" class="btn btn-primary-custom" target="_blank">View Website</a>
                    </div>
                </div>

                <!-- Dashboard statistics cards. -->
                <div class="row g-4">

                    <!-- Total categories statistic. -->
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="bi bi-tags-fill"></i></div>
                            <p class="text-muted mb-2">Total Categories</p>
                            <div class="stat-number"><?= (int) $totalCategories; ?></div>
                            <p class="stat-subtext">
                                <?= $totalCategories > 0 ? e($avgItemsPerCategory) . ' items on average' : 'Add your first category'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Total menu items statistic. -->
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="bi bi-cup-hot-fill"></i></div>
                            <p class="text-muted mb-2">Total Menu Items</p>
                            <div class="stat-number"><?= (int) $totalMenuItems; ?></div>
                            <p class="stat-subtext">
                                Across <?= (int) $totalCategories; ?> categor<?= $totalCategories === 1 ? 'y' : 'ies'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Available menu items statistic and availability percentage. -->
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon stat-icon-success">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                            <p class="text-muted mb-2">Available Items</p>
                            <div class="stat-number"><?= (int) $availableItems; ?></div>

                            <!-- Visual progress bar showing the percentage of available items. -->
                            <div
                                class="stat-bar"
                                role="img"
                                aria-label="<?= (int) $availablePercent; ?>% of menu is available"
                            >
                                <div
                                    class="stat-bar-fill"
                                    style="width: <?= (int) $availablePercent; ?>%;"
                                ></div>
                            </div>

                            <p class="stat-subtext">
                                <?= (int) $availablePercent; ?>% of menu
                            </p>
                        </div>
                    </div>

                    <!-- Unavailable menu items statistic. -->
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon stat-icon-muted">
                                <i class="bi bi-slash-circle-fill"></i>
                            </div>

                            <p class="text-muted mb-2">Unavailable Items</p>
                            <div class="stat-number"><?= (int) $unavailableItems; ?></div>

                            <p class="stat-subtext">
                                <?= $unavailableItems > 0
                                    ? 'Hidden from the public menu'
                                    : 'Everything is live'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Total contact messages statistic. -->
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>

                            <p class="text-muted mb-2">Contact Messages</p>
                            <div class="stat-number"><?= (int) $totalMessages; ?></div>

                            <p class="stat-subtext">
                                <?= $messagesToday > 0
                                    ? (int) $messagesToday . ' new today'
                                    : 'None yet today'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Total orders statistic. -->
                    <div class="col-md-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="bi bi-bag-check-fill"></i>
                            </div>

                            <p class="text-muted mb-2">Orders</p>
                            <div class="stat-number"><?= (int) $totalOrders; ?></div>

                            <p class="stat-subtext">
                                <?= $ordersToday > 0
                                    ? (int) $ordersToday . ' new today'
                                    : 'None yet today'; ?>
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Recent contact messages/activity section. -->
                <div class="row g-4 mt-1">
                    <div class="col-12">
                        <div class="table-card p-4">

                            <!-- Recent messages heading and link to the complete message list. -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="mb-0">Recent Messages</h4>
                                <a
                                    href="<?= url('admin/messages.php') ?>"
                                    class="btn btn-sm btn-outline-dark rounded-pill"
                                >
                                    View all
                                </a>
                            </div>

                            <!-- Show an empty message when no contact messages exist. -->
                            <?php if (empty($recentMessages)): ?>
                                <p class="text-muted mb-0">No messages yet.</p>

                            <?php else: ?>

                                <!-- Display the five most recent contact messages. -->
                                <ul class="activity-list">
                                    <?php foreach ($recentMessages as $recentMessage): ?>
                                        <li>
                                            <span>
                                                <strong><?= e($recentMessage['name']); ?></strong>
                                                — <?= e($recentMessage['subject']); ?>
                                            </span>

                                            <!-- Display the message creation date and time safely. -->
                                            <span class="activity-meta">
                                                <?= e(date('M j, g:i A', strtotime($recentMessage['created_at']))); ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                            <?php endif; ?>

                        </div>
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
