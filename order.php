
<?php

/**
 * Public order page.
 *
 * A single-form ordering flow (no cart/quantities): visitors describe
 * what they want in a free-text field along with their name and phone
 * number, and it's saved to the `orders` table for the café to call
 * back and confirm. Mirrors contact.php's structure and validation.
 */

// Start the session so CSRF tokens and form state can be stored securely.
session_start();

// Load the database connection helper and common utility functions.
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Create a CSRF token for the order form if one does not already exist.
if (empty($_SESSION['order_csrf'])) {
    $_SESSION['order_csrf'] = bin2hex(random_bytes(16));
}

// Store validation errors and the success message for display.
$errors = [];
$success = '';
$formToken = $_SESSION['order_csrf'];

// Process the order form only when it is submitted using POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify the submitted CSRF token before processing any form data.
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['order_csrf'], (string) $_POST['csrf_token'])) {
        $errors[] = 'Invalid form request. Please try again.';
    } else {

        // Read and clean the submitted order form values.
        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $itemsWanted = trim((string) ($_POST['items_wanted'] ?? ''));
        $notes = trim((string) ($_POST['notes'] ?? ''));

        // Check that all required fields contain a value.
        if ($name === '' || $phone === '' || $itemsWanted === '') {
            $errors[] = 'Please fill in your name, phone number, and what you\'d like to order.';
        }

        // Remove characters that are not normally used in phone numbers.
        $phone = preg_replace('/[^0-9+\-\s()]/', '', $phone);

        // Validate the maximum length of the submitted fields.
        if (strlen($name) > 100) {
            $errors[] = 'Name must be 100 characters or less.';
        }

        if (strlen($phone) > 20) {
            $errors[] = 'Phone number must be 20 characters or less.';
        }

        if (strlen($itemsWanted) > 1000) {
            $errors[] = 'Order details must be 1000 characters or less.';
        }

        if (strlen($notes) > 500) {
            $errors[] = 'Notes must be 500 characters or less.';
        }

        // Save the order to the database only when validation succeeds.
        if (empty($errors)) {
            try {
                // Create a database connection.
                $pdo = getDbConnection();

                // Prepare the INSERT query using placeholders for safe parameter binding.
                $stmt = $pdo->prepare(
                    'INSERT INTO orders (name, phone, items_wanted, notes) VALUES (:name, :phone, :items_wanted, :notes)'
                );

                // Execute the prepared statement with the submitted form values.
                $stmt->execute([
                    ':name' => $name,
                    ':phone' => $phone,
                    ':items_wanted' => $itemsWanted,
                    ':notes' => $notes !== '' ? $notes : null,
                ]);

                // Display a success message after the database insert succeeds.
                $success = 'Thank you! Your order has been received — we\'ll call you shortly to confirm.';

                // Generate a new CSRF token after successful form submission.
                $_SESSION['order_csrf'] = bin2hex(random_bytes(16));

                // Clear submitted POST data so the form fields are reset.
                $_POST = [];
            } catch (PDOException $e) {

                // Show a user-friendly error without exposing database details.
                $errors[] = 'Unable to place your order right now. Please try again later.';
            }
        }
    }
}

// Set the page title used by the shared header.
$pageTitle = 'Order';

// Load the shared website header and navigation.
include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

    <!-- Page banner introducing the order section. -->
    <section class="page-banner">
        <div class="container text-center">
            <p class="text-uppercase text-warning fw-bold mb-3">Place an order</p>
            <h1>Tell us what you're craving.</h1>
        </div>
    </section>

    <!-- Order form section. -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="text-center mb-4">
                        <p class="text-muted">
                            Browse our <a href="<?= e(url('menu.php')); ?>">full menu</a> for ideas, then let us know
                            what you'd like below. We'll call you to confirm your order and pickup time.
                        </p>
                    </div>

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

                    <!-- Order form for visitors to request items from the café. -->
                    <form method="POST" class="contact-form" novalidate>

                        <!-- Hidden CSRF token protects the form from unauthorized requests. -->
                        <input type="hidden" name="csrf_token" value="<?= e($formToken); ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" id="name" name="name" class="form-control" value="<?= isset($_POST['name']) ? e($_POST['name']) : ''; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="<?= isset($_POST['phone']) ? e($_POST['phone']) : ''; ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="items_wanted" class="form-label">What would you like to order? *</label>
                                <textarea id="items_wanted" name="items_wanted" class="form-control" rows="4" placeholder="e.g. 2x Cappuccino, 1x Butter Croissant" required><?= isset($_POST['items_wanted']) ? e($_POST['items_wanted']) : ''; ?></textarea>
                            </div>

                            <div class="col-12">
                                <label for="notes" class="form-label">Special Notes (optional)</label>
                                <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Any allergies, preferences, or pickup time requests"><?= isset($_POST['notes']) ? e($_POST['notes']) : ''; ?></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom">Place Order</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
