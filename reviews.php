<?php
$pageTitle = 'Reviews';
include __DIR__ . '/includes/header.php';
?>

<main>
    <!-- Page banner introducing the customer reviews section. -->
    <section class="page-banner">
        <div class="container text-center">
            <p class="text-uppercase text-warning fw-bold mb-3">Customer voices</p>
            <h1>What Our Guests Say</h1>
        </div>
    </section>

    <!-- Reviews section displaying feedback and ratings from café guests. -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <p class="text-uppercase text-warning fw-bold mb-2">Reviews</p>
                <h2 class="section-title">Loved by our regulars</h2>
            </div>
            <div class="row g-4">
                <!-- First customer review with a five-star rating. -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card h-100 review-card">
                        <div class="review-stars">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <p class="mb-3">"My favorite spot to start the day. The espresso is consistently excellent and the staff remember my order."</p>
                        <h4 class="mb-0">Amara O.</h4>
                        <p class="text-muted small mb-0">Regular guest</p>
                    </div>
                </div>

                <!-- Second customer review highlighting the café's remote-work environment. -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card h-100 review-card">
                        <div class="review-stars">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <p class="mb-3">"Calm atmosphere, great wifi, and the pastries are always fresh. My go-to place for remote work."</p>
                        <h4 class="mb-0">Daniyal R.</h4>
                        <p class="text-muted small mb-0">Remote worker</p>
                    </div>
                </div>

                <!-- Third customer review with a four-and-a-half-star rating. -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card h-100 review-card">
                        <div class="review-stars">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                        </div>
                        <p class="mb-3">"Warm hospitality every single visit. It genuinely feels like a neighborhood gathering place."</p>
                        <h4 class="mb-0">Sofia M.</h4>
                        <p class="text-muted small mb-0">Local resident</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call-to-action section inviting visitors to share their own feedback. -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="section-title">Been to Café Aurora?</h2>
            <p class="subtle-text mx-auto" style="max-width: 680px;">We'd love to hear about your visit — get in touch and share your experience with us.</p>
            <a href="<?= url('contact.php') ?>" class="btn btn-primary-custom mt-3">Share Your Feedback</a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
