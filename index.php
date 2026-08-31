<?php

// Load the database connection helper used to retrieve featured menu items.
require_once __DIR__ . '/config/database.php';

// Store the featured menu items that will be displayed on the homepage.
$featured = [];

try {
    // Create a database connection.
    $pdo = getDbConnection();

    // Retrieve the three most recently created available menu items,
    // including the name of each item's category.
    $stmt = $pdo->prepare(
        'SELECT m.*, c.name AS category_name
         FROM menu_items m
         INNER JOIN categories c ON c.id = m.category_id
         WHERE m.status = :status
         ORDER BY m.created_at DESC
         LIMIT 3'
    );

    // Execute the prepared query using the available status value.
    $stmt->execute([':status' => 'available']);

    // Store the returned menu items for use in the homepage.
    $featured = $stmt->fetchAll();
} catch (PDOException $e) {
    // Keep the featured items empty if the database request fails.
    $featured = [];
}

// Set the title used by the shared website header.
$pageTitle = 'Home';

// Load the shared header/navigation for the homepage.
include __DIR__ . '/includes/header.php';
?>

<main>

    <!-- Main hero section introducing Café Aurora and its primary actions. -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-7">

                    <!-- Animated introductory text populated by the website JavaScript. -->
                    <p id="typedText" class="text-uppercase text-warning fw-bold mb-3 letter-spacing"></p>

                    <h1>Crafted coffee for your everyday rituals.</h1>

                    <p class="mt-4">From espresso pours to fresh brunch favorites, Café Aurora brings warm hospitality, premium ingredients, and a calm space to connect.</p>

                    <!-- Primary calls to action for exploring the menu and contacting the café. -->
                    <div class="d-flex gap-3 flex-wrap mt-4">
                        <a href="<?= url('menu.php') ?>" class="btn btn-primary-custom">Explore Menu</a>
                        <a href="<?= url('contact.php') ?>" class="btn btn-outline-custom">Book a Table</a>
                    </div>
                </div>

                <!-- Hero image representing the café's coffee experience. -->
                <div class="col-lg-5 text-center">
                   <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=900&q=80"
     alt="Coffee preparation"
     class="img-fluid hero-coffee-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Feature section highlighting the main reasons guests choose Café Aurora. -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Why guests love Café Aurora</h2>
                <p class="subtle-text mx-auto" style="max-width: 700px;">A thoughtfully designed space for coffee lovers, students, remote workers, and neighborhood friends.</p>
            </div>

            <!-- Four feature cards describing the café experience. -->
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-cup-hot-fill"></i></div>
                        <h4 class="mb-2">Artisan Coffee</h4>
                        <p class="mb-0">Precision-crafted espresso, single-origin pours, and seasonal favorites.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-egg-fried"></i></div>
                        <h4 class="mb-2">Fresh Breakfast</h4>
                        <p class="mb-0">Balanced meals made with local ingredients and comforting flavors.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-laptop"></i></div>
                        <h4 class="mb-2">Remote Friendly</h4>
                        <p class="mb-0">Plugs, quiet corners, and welcoming chairs for focused time.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-people-fill"></i></div>
                        <h4 class="mb-2">Community Vibe</h4>
                        <p class="mb-0">Thoughtful service and a neighborhood feel that keeps people coming back.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brand story section explaining the idea and values behind Café Aurora. -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="signature-banner p-4 p-lg-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <p class="text-uppercase text-warning fw-bold mb-3">Our story</p>
                        <h2 class="section-title mb-3">Brewed with intention, served with heart.</h2>
                        <p class="subtle-text">Café Aurora began with one simple idea: create a local gathering place where great coffee, comforting food, and genuine hospitality shape each day. We source quality ingredients, support local makers, and build moments that feel personal.</p>

                        <!-- Link to the full About page. -->
                        <a href="<?= url('about.php') ?>" class="btn btn-primary-custom mt-3">Learn More</a>
                    </div>

                    <!-- Supporting image for the café story section. -->
                    <div class="col-lg-6">
                        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=80" alt="Cafe interior" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured menu section displaying the latest available menu items. -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <p class="text-uppercase text-warning fw-bold mb-2">Popular picks</p>
                    <h2 class="section-title mb-0">This week’s favorites</h2>
                </div>

                <!-- Link to the complete menu page. -->
                <a href="<?= url('menu.php') ?>" class="btn btn-outline-dark rounded-pill">View full menu</a>
            </div>

            <div class="row g-4">

                <!-- Display a message when no featured menu items are available. -->
                <?php if (empty($featured)): ?>
                    <div class="col-12">
                        <div class="empty-state text-center">
                            <h4>No featured menu items yet.</h4>
                            <p class="mb-0 text-muted">Please add products from the admin panel.</p>
                        </div>
                    </div>

                <?php else: ?>

                    <!-- Loop through the featured menu items retrieved from the database. -->
                    <?php foreach ($featured as $item): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="menu-card h-100">

                                <!-- Use the uploaded menu image when available, otherwise use a default image. -->
                                <img src="<?= e(!empty($item['image']) ? url('uploads/menu/' . $item['image']) : 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80'); ?>" alt="<?= e($item['name']); ?>">

                                <div class="menu-card-body">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

                                        <!-- Escape menu data before displaying it in the page. -->
                                        <h4 class="mb-0"><?= e($item['name']); ?></h4>

                                        <!-- Display the menu item's price with two decimal places. -->
                                        <span class="price-badge">Rs. <?= number_format((float)$item['price'], 2); ?></span>
                                    </div>

                                    <!-- Display the category and description of the menu item. -->
                                    <p class="text-muted mb-3"><?= e($item['category_name']); ?></p>
                                    <p class="mb-0"><?= e($item['description']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials section showing feedback from café guests. -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <p class="text-uppercase text-warning fw-bold mb-2">Guest stories</p>
                <h2 class="section-title">What people say about us</h2>
            </div>

            <!-- Three guest testimonial cards. -->
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card h-100">
                        <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p class="testimonial-quote">"My morning stop for the last two years. The espresso is consistently excellent and the staff remember my order."</p>
                        <div class="testimonial-author">
                            <span class="testimonial-avatar">J</span>
                            <div>
                                <strong>Jordan M.</strong>
                                <span>Regular guest</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="testimonial-card h-100">
                        <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p class="testimonial-quote">"Quiet corners, fast wifi, and genuinely great pastries. It's become my go-to spot for remote work days."</p>
                        <div class="testimonial-author">
                            <span class="testimonial-avatar">P</span>
                            <div>
                                <strong>Priya S.</strong>
                                <span>Remote worker</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="testimonial-card h-100">
                        <div class="testimonial-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p class="testimonial-quote">"Booked the corner table for a birthday brunch and the whole experience felt genuinely thoughtful, start to finish."</p>
                        <div class="testimonial-author">
                            <span class="testimonial-avatar">M</span>
                            <div>
                                <strong>Marcus T.</strong>
                                <span>Weekend regular</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Photo strip showcasing different moments and areas of the café. -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <p class="text-uppercase text-warning fw-bold mb-2">@cafeaurora</p>
                <h2 class="section-title">Moments from our counter</h2>
            </div>

            <!-- Gallery images displayed in a horizontal photo strip. -->
            <div class="photo-strip">
                <img src="https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=500&q=80" alt="Latte art close-up">
                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=500&q=80" alt="Pastry case">
                <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=500&q=80" alt="Barista at work">
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=500&q=80" alt="Cafe seating area">
                <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=500&q=80" alt="Coffee cup on table">
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
