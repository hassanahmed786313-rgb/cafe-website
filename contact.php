
<?php

// Start the session so CSRF tokens and form state can be stored securely.
session_start();

// Load the database connection helper and common utility functions.
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Create a CSRF token for the contact form if one does not already exist.
if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(16));
}

// Store validation errors and the success message for display.
$errors = [];
$success = '';
$formToken = $_SESSION['contact_csrf'];

// Process the contact form only when it is submitted using POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify the submitted CSRF token before processing any form data.
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['contact_csrf'], (string) $_POST['csrf_token'])) {
        $errors[] = 'Invalid form request. Please try again.';
    } else {

        // Read and clean the submitted contact form values.
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        // Check that all required fields contain a value.
        if ($name === '' || $email === '' || $subject === '' || $message === '') {
            $errors[] = 'Please fill in all required fields.';
        }

        // Validate the submitted email address when one is provided.
        if (!empty($email) && !isValidEmail($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        // Remove characters that are not normally used in phone numbers.
        $phone = preg_replace('/[^0-9+\-\s()]/', '', $phone);

        // Validate the maximum length of the submitted fields.
        if (strlen($name) > 100) {
            $errors[] = 'Name must be 100 characters or less.';
        }

        if (strlen($email) > 150) {
            $errors[] = 'Email must be 150 characters or less.';
        }

        if (strlen($subject) > 150) {
            $errors[] = 'Subject must be 150 characters or less.';
        }

        if (strlen($phone) > 20) {
            $errors[] = 'Phone number must be 20 characters or less.';
        }

        // Save the message to the database only when validation succeeds.
        if (empty($errors)) {
            try {
                // Create a database connection.
                $pdo = getDbConnection();

                // Prepare the INSERT query using placeholders for safe parameter binding.
                $stmt = $pdo->prepare(
                    'INSERT INTO messages (name, email, phone, subject, message) VALUES (:name, :email, :phone, :subject, :message)'
                );

                // Execute the prepared statement with the submitted form values.
                $stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':phone' => $phone,
                    ':subject' => $subject,
                    ':message' => $message,
                ]);

                // Display a success message after the database insert succeeds.
                $success = 'Thank you! Your message has been sent successfully.';

                // Generate a new CSRF token after successful form submission.
                $_SESSION['contact_csrf'] = bin2hex(random_bytes(16));

                // Clear submitted POST data so the form fields are reset.
                $_POST = [];
            } catch (PDOException $e) {

                // Show a user-friendly error without exposing database details.
                $errors[] = 'Unable to send your message right now. Please try again later.';
            }
        }
    }
}

// Set the page title used by the shared header.
$pageTitle = 'Contact';

// Load the shared website header and navigation.
include __DIR__ . '/includes/header.php';
?>

<main>

    <!-- Page banner introducing the contact section. -->
    <section class="page-banner">
        <div class="container text-center">
            <p class="text-uppercase text-warning fw-bold mb-3">Get in touch</p>
            <h1>Let’s make your next coffee moment special.</h1>
        </div>
    </section>

    <!-- Contact information and contact form section. -->
    <section class="py-5">
        <div class="container">
            <div class="row gy-4">

                <!-- Café address, contact details, map, and social links. -->
                <div class="col-lg-5">
                    <div class="info-card h-100">
                        <h3 class="mb-3">Visit us</h3>
                        <p class="mb-4">We’d love to welcome you for your next catch-up, quiet work session, or special event.</p>

                        <ul class="list-unstyled">
                            <li class="mb-3"><i class="bi bi-geo-alt-fill text-warning me-2"></i> 14 Market Lane, Downtown</li>
                            <li class="mb-3"><i class="bi bi-telephone-fill text-warning me-2"></i> +1 (555) 204-9090</li>
                            <li class="mb-3"><i class="bi bi-envelope-fill text-warning me-2"></i> hello@cafeaurora.com</li>
                            <li><i class="bi bi-clock-fill text-warning me-2"></i> Mon - Sun: 7:00 AM - 9:00 PM</li>
                        </ul>

                        <!-- Embedded map showing the café location. -->
                        <div class="mt-4 rounded-4 overflow-hidden border border-warning-subtle" style="height: 220px;">
                            <iframe
                                src="https://maps.google.com/maps?q=14%20Market%20Lane%2C%20Downtown&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                width="100%" height="220" style="border:0;" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Café Aurora location map"></iframe>
                        </div>

                        <!-- Social media links for the café. -->
                        <div class="social-icons mt-4">
                            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Contact form and its validation messages. -->
                <div class="col-lg-7">

                    <!-- Display the success message after a successful submission. -->
                    <?php if ($success !== ''): ?>
                        <div class="alert alert-success alert-box mb-3"><?= e($success); ?></div>
                    <?php endif; ?>

                    <!-- Display validation errors when the submitted form is invalid. -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger alert-box mb-3">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Contact form for visitors to send a message to the café. -->
                    <form method="POST" class="contact-form" novalidate>

                        <!-- Hidden CSRF token protects the form from unauthorized requests. -->
                        <input type="hidden" name="csrf_token" value="<?= e($formToken); ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" id="name" name="name" class="form-control" value="<?= isset($_POST['name']) ? e($_POST['name']) : ''; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= isset($_POST['email']) ? e($_POST['email']) : ''; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="<?= isset($_POST['phone']) ? e($_POST['phone']) : ''; ?>">
                            </div>

                            <div class="col-md-6">
                                <label for="subject" class="form-label">Subject *</label>
                                <input type="text" id="subject" name="subject" class="form-control" value="<?= isset($_POST['subject']) ? e($_POST['subject']) : ''; ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Message *</label>
                                <textarea id="message" name="message" class="form-control" rows="5" required><?= isset($_POST['message']) ? e($_POST['message']) : ''; ?></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Frequently asked questions section. -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <p class="text-uppercase text-warning fw-bold mb-2">Good to know</p>
                <h2 class="section-title">Frequently asked questions</h2>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <!-- Bootstrap accordion containing common customer questions. -->
                    <div class="accordion faq-accordion" id="faqAccordion">

                        <!-- Reservation question and answer. -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Do you take reservations?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">We welcome walk-ins, and larger groups can request a table in advance through the contact form above.</div>
                            </div>
                        </div>

                        <!-- Parking question and answer. -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Is parking available nearby?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Street parking is available along Market Lane, with a public lot two blocks away.</div>
                            </div>
                        </div>

                        <!-- Catering and private events question and answer. -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Do you offer catering or private events?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Yes — reach out through the contact form with your event details and we'll follow up.</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
