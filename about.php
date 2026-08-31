<?php
$pageTitle = 'About';
include __DIR__ . '/includes/header.php';
?>

<main>
    <!-- Page banner introducing the About section. -->
    <section class="page-banner">
        <div class="container text-center">
            <p class="text-uppercase text-warning fw-bold mb-3">Our story</p>
            <h1>About Café Aurora</h1>
        </div>
    </section>

    <!-- Main café story section explaining the background and purpose of Café Aurora. -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <img src="<?= url('assets/images/cafe-story.svg') ?>" alt="Café Aurora story illustration" class="img-fluid rounded-4 shadow-lg">
                </div>
                <div class="col-lg-6">
                    <p class="text-uppercase text-warning fw-bold mb-2">A neighborhood ritual</p>
                    <h2 class="section-title">Built for connection and comfort.</h2>
                    <p class="subtle-text">Café Aurora began with a simple idea: create a welcoming place where quality coffee, fresh food, and genuine conversation could sit at the center of everyday life. We wanted to build a neighborhood space that feels equally comfortable for a quick espresso and a long, meaningful conversation.</p>
                    <p class="subtle-text">Our story is shaped by thoughtful service, local sourcing, and an appreciation for slow rituals. Every cup is brewed with care, every pastry is prepared with intention, and every corner of our café is designed to make guests feel comfortable, inspired, and at home.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission, vision, and values section describing the café's core principles. -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row gy-4 mission-row">
                <div class="col-md-4">
                    <div class="info-card h-100">
                        <span class="info-card-number"></span>
                        <div class="feature-icon"><i class="bi bi-bullseye"></i></div>
                        <h4>Mission</h4>
                        <p>To serve exceptional coffee and thoughtfully prepared food in a warm, welcoming environment that supports community and connection.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card h-100">
                        <span class="info-card-number"></span>
                        <div class="feature-icon"><i class="bi bi-eye"></i></div>
                        <h4>Vision</h4>
                        <p>To become the go-to local café for meaningful routines, memorable conversations, and a truly elevated everyday experience.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card h-100">
                        <span class="info-card-number"></span>
                        <div class="feature-icon"><i class="bi bi-heart-fill"></i></div>
                        <h4>Values</h4>
                        <p>We value hospitality, quality ingredients, sustainability, and the small moments that turn daily rituals into lasting memories.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature section highlighting the main reasons guests choose Café Aurora. -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <p class="text-uppercase text-warning fw-bold mb-2">Why choose us</p>
                <h2 class="section-title">A space designed for better moments.</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-mug-hot"></i></div>
                        <h4>Premium coffee</h4>
                        <p>Carefully selected beans and expert barista craftsmanship in every cup.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-egg-fried"></i></div>
                        <h4>Fresh flavors</h4>
                        <p>Comforting food, breakfast favorites, and seasonal specials made with care.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-house-heart"></i></div>
                        <h4>Warm atmosphere</h4>
                        <p>Soft lighting, relaxed textures, and an inviting layout that encourages lingering.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-people-fill"></i></div>
                        <h4>Community focus</h4>
                        <p>A welcoming place for locals, students, remote workers, and coffee enthusiasts.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Atmosphere section explaining how the café environment is designed for different guest needs. -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <p class="text-uppercase text-warning fw-bold mb-2">The atmosphere</p>
                    <h2 class="section-title">Designed to slow you down and lift you up.</h2>
                    <p class="subtle-text">From early-morning meetings to late-afternoon catch-ups, our café is built to support a variety of moments. The layout balances comfort and productivity, while the décor and soundscape create a calm, polished environment.</p>
                    <p class="subtle-text">We believe the right atmosphere fosters meaningful connection, whether you’re reading quietly, working remotely, or enjoying a favorite dessert with friends.</p>
                </div>
                <div class="col-lg-6">
                    <img src="<?= url('assets/images/cafe-story.svg') ?>" alt="Café Aurora interior concept" class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Team section introducing the people responsible for the café's daily experience. -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <p class="text-uppercase text-warning fw-bold mb-2">Meet the team</p>
                <h2 class="section-title">The people behind your cup</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="team-card text-center h-100">
                        <div class="team-avatar">
                            <img src="<?= url('assets/images/arvature 1.jpg') ?>" alt="Hassan Ahmed">

                        </div>
                        <h4 class="mb-1">Hassan Ahmed</h4>
                        <p class="text-muted mb-0">Head Barista</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="team-card text-center h-100">
                        <div class="team-avatar">
                            <img src="<?= url('assets/images/arvature 2.jpg') ?>" alt="Farhan Khan">
                        </div>
                        <h4 class="mb-1">Farhan Khan</h4>
                        <p class="text-muted mb-0">Pastry Chef</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="team-card text-center h-100">
                        <div class="team-avatar">
                            <img src="<?= url('assets/images/arvature 3.jpg') ?>" alt="Usman Ali">
                        </div>
                        <h4 class="mb-1">Usman Ali</h4>
                        <p class="text-muted mb-0">Café Manager</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final call-to-action encouraging visitors to plan a visit to the café. -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="section-title">Visit Café Aurora</h2>
            <p class="subtle-text mx-auto" style="max-width: 680px;">Come by for your next coffee break, weekend brunch, or quiet work session. We’re ready to welcome you with something warm and memorable.</p>
            <a href="<?= url('contact.php') ?>" class="btn btn-primary-custom mt-3">Plan Your Visit</a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>