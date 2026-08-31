<?php
// Set the HTTP response status to 404 to indicate that the requested page was not found.
http_response_code(404);

$pageTitle = 'Page Not Found';
include __DIR__ . '/includes/header.php';
?>

<main>
    <!-- Page banner displaying the 404 error message. -->
    <section class="page-banner">
        <div class="container text-center">
            <p class="text-uppercase text-warning fw-bold mb-3">Error 404</p>
            <h1>We couldn't find that page.</h1>
        </div>
    </section>

    <!-- Main error message with navigation options to return to the website. -->
    <section class="py-5">
        <div class="container text-center">
            <p class="subtle-text mx-auto mb-4" style="max-width: 560px;">
                The page you're looking for may have moved or no longer exists.
                Let's get you back to something delicious.
            </p>
            
            <!-- Navigation buttons providing quick access to the home page and menu. -->
            <div class="d-flex gap-3 flex-wrap justify-content-center">
                <a href="<?= url('index.php') ?>" class="btn btn-primary-custom">Back to Home</a>
                <a href="<?= url('menu.php') ?>" class="btn btn-outline-dark rounded-pill">View Menu</a>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
