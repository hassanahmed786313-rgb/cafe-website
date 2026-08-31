<?php

// Load the database connection helper used to retrieve menu categories and items.
require_once __DIR__ . '/config/database.php';

// Initialize arrays used to store categories and menu items.
$categories = [];
$menuItems = [];

// Read an optional category ID from the URL.
$selectedCategoryId = isset($_GET['category']) ? (int) $_GET['category'] : 0;

// Read optional category names from the URL for grouped category filtering.
$selectedGroup = isset($_GET['categories']) ? trim($_GET['categories']) : '';

try {
    // Create a database connection.
    $pdo = getDbConnection();

    // Retrieve all menu categories in alphabetical order.
    $categoryStmt = $pdo->prepare('SELECT * FROM categories ORDER BY name ASC');
    $categoryStmt->execute();
    $categories = $categoryStmt->fetchAll();

    // Store the category IDs that should be used to filter menu items.
    $selectedCategoryIds = [];

    // If a specific category ID was selected, use that category.
    if ($selectedCategoryId > 0) {
        $selectedCategoryIds = [$selectedCategoryId];

    // Otherwise, check whether a group of category names was requested.
    } elseif ($selectedGroup !== '') {

        // Convert the comma-separated category names into a trimmed array.
        $groupNames = array_map('trim', explode(',', $selectedGroup));

        // Match the requested category names with the available categories.
        foreach ($categories as $category) {
            if (in_array($category['name'], $groupNames, true)) {
                $selectedCategoryIds[] = (int) $category['id'];
            }
        }
    }

    // If one or more categories were selected, retrieve items from those categories.
    if (!empty($selectedCategoryIds)) {

        // Create one safe placeholder for each selected category ID.
        $placeholders = implode(',', array_fill(0, count($selectedCategoryIds), '?'));

        // Retrieve available menu items belonging to the selected categories.
        $stmt = $pdo->prepare(
            "SELECT m.*, c.name AS category_name
             FROM menu_items m
             INNER JOIN categories c ON c.id = m.category_id
             WHERE m.category_id IN ($placeholders)
             AND m.status = ?
             ORDER BY c.name ASC, m.name ASC"
        );

        // Execute the query using the selected category IDs and available status.
        $stmt->execute(array_merge($selectedCategoryIds, ['available']));

    } else {

        // If no category filter is selected, retrieve all available menu items.
        $stmt = $pdo->prepare(
            'SELECT m.*, c.name AS category_name
             FROM menu_items m
             INNER JOIN categories c ON c.id = m.category_id
             WHERE m.status = :status
             ORDER BY c.name ASC, m.name ASC'
        );

        // Execute the query for available menu items.
        $stmt->execute([':status' => 'available']);
    }

    // Store the retrieved menu items for display.
    $menuItems = $stmt->fetchAll();

} catch (PDOException $e) {

    // Keep the page usable without exposing database errors to visitors.
    $categories = [];
    $menuItems = [];
}

// Set the page title used by the shared header.
$pageTitle = 'Menu';

// Load the shared website header and navigation.
include __DIR__ . '/includes/header.php';
?>

<main>

    <!-- Page banner introducing the café menu. -->
    <section class="page-banner">
        <div class="container text-center">
            <p class="text-uppercase text-warning fw-bold mb-3">Our menu</p>
            <h1>Fresh flavors, every day</h1>
        </div>
    </section>

    <!-- Main menu section containing search, category filters, and menu items. -->
    <section class="py-5">
        <div class="container">

            <!-- Display an empty state when no menu categories exist. -->
            <?php if (empty($categories)): ?>
                <div class="empty-state text-center">
                    <h4>No menu categories available yet.</h4>
                    <p class="mb-0 text-muted">Create categories from the admin dashboard.</p>
                </div>

            <?php else: ?>

                <!-- Menu search and category filter controls. -->
                <div class="mb-4">

                    <!-- Search field used by the menu JavaScript functionality. -->
                    <div class="menu-search mb-3">
                        <i class="bi bi-search"></i>
                        <input type="text" id="menuSearch" placeholder="Search the menu...">
                    </div>

                    <!-- Category filter buttons. -->
                    <div class="d-flex flex-wrap gap-2">

                        <!-- Link for displaying all available menu items. -->
                        <a href="<?= e(url('menu.php')); ?>" class="btn btn-sm <?= ($selectedCategoryId === 0 && $selectedGroup === '') ? 'btn-dark' : 'btn-outline-dark'; ?> rounded-pill">All</a>

                        <!-- Generate one filter button for each available category. -->
                        <?php foreach ($categories as $category): ?>
                            <a href="<?= e(url('menu.php?category=' . (int)$category['id'])); ?>" class="btn btn-sm <?= $selectedCategoryId === (int)$category['id'] ? 'btn-dark' : 'btn-outline-dark'; ?> rounded-pill">
                                <?= e($category['name']); ?>
                            </a>
                        <?php endforeach; ?>

                    </div>
                </div>

                <!-- Display an empty state when no items match the selected category. -->
                <?php if (empty($menuItems)): ?>
                    <div class="empty-state text-center">
                        <h4>No items found for this selection.</h4>
                        <p class="mb-0 text-muted">Please check back soon or choose another category.</p>
                    </div>

                <?php else: ?>

                    <!-- Display the available menu items in responsive Bootstrap columns. -->
                    <div class="row g-4">
                        <?php foreach ($menuItems as $item): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="menu-card h-100">

                                    <!-- Display the uploaded menu image or a default image when no image exists. -->
                                    <img src="<?= e(!empty($item['image']) ? url('uploads/menu/' . $item['image']) : 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80'); ?>" alt="<?= e($item['name']); ?>">

                                    <div class="menu-card-body">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

                                            <!-- Display the safely escaped menu item name. -->
                                            <h4 class="mb-0"><?= e($item['name']); ?></h4>

                                            <!-- Display the menu item's price with two decimal places. -->
                                            <span class="price-badge">Rs. <?= number_format((float)$item['price'], 2); ?></span>
                                        </div>

                                        <!-- Display the item's category and description. -->
                                        <p class="mb-2 text-muted small"><?= e($item['category_name']); ?></p>
                                        <p class="mb-0"><?= e($item['description']); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>
            <?php endif; ?>

        </div>
    </section>

    <!-- Call-to-action inviting visitors to place an order after browsing the menu. -->
    <section class="py-5 bg-light text-center">
        <div class="container">
            <p class="text-uppercase text-warning fw-bold mb-2">Ready to order?</p>
            <h2 class="section-title mb-3">Skip the wait — order ahead.</h2>
            <p class="text-muted mb-4">Let us know what you'd like and we'll have it ready for pickup.</p>
            <a href="<?= e(url('order.php')); ?>" class="btn btn-primary-custom">Place an Order</a>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
