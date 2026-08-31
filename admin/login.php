<?php
// Configure the admin session cookie with secure settings before starting the session.
session_name('cafe_website_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Load the database connection and shared helper functions required by the login process.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect already authenticated administrators directly to the admin dashboard.
if (isAdminLoggedIn()) {
    redirect('/admin/index.php');
}

// Generate a CSRF token to protect the login form against forged requests.
$csrfToken = generateCsrfToken();

// Configure the maximum number of failed login attempts and the temporary lockout period.
$maxAttempts = 5;
$lockoutSeconds = 60;

// Retrieve the current login attempt count and the time of the most recent failed attempt.
$attempts = $_SESSION['login_attempts'] ?? 0;
$lastAttempt = $_SESSION['login_last_attempt'] ?? 0;
$secondsSinceLast = time() - $lastAttempt;

// Determine whether the login form should currently be locked because of repeated failed attempts.
$isLockedOut = ($attempts >= $maxAttempts && $secondsSinceLast < $lockoutSeconds);

$error = '';

// Display a temporary lockout message when too many login attempts have been made.
if ($isLockedOut) {
    $error = 'Too many failed login attempts. Please wait ' . ($lockoutSeconds - $secondsSinceLast) . ' seconds and try again.';
}

// Process the login form only when it is submitted using POST and the account is not locked out.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLockedOut) {

    // Validate the CSRF token before processing any submitted login credentials.
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        $error = 'Invalid form request. Please try again.';
    } else {
        // Read and clean the submitted username and password values.
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        // Ensure that both required login fields have been provided.
        if ($username === '' || $password === '') {
            $error = 'Please enter both username and password.';
        } else {
            try {
                // Open a database connection and retrieve the administrator account by username.
                $pdo = getDbConnection();
                $stmt = $pdo->prepare('SELECT id, username, password FROM admins WHERE username = :username LIMIT 1');
                $stmt->execute([':username' => $username]);
                $admin = $stmt->fetch();

                // Verify that the account exists and that the submitted password matches its stored hash.
                if (!$admin || !password_verify($password, $admin['password'])) {
                    // Record the failed attempt and its timestamp for login rate limiting.
                    $_SESSION['login_attempts'] = $attempts + 1;
                    $_SESSION['login_last_attempt'] = time();
                    $error = 'Invalid username or password.';
                } else {
                    // Clear failed login tracking after successful authentication.
                    unset($_SESSION['login_attempts'], $_SESSION['login_last_attempt']);

                    // Regenerate the session ID after login to help prevent session fixation attacks.
                    session_regenerate_id(true);

                    // Store the authenticated administrator's ID and username in the session.
                    $_SESSION['admin_id'] = (int) $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];

                    // Redirect the authenticated administrator to the admin dashboard.
                    redirect('/admin/index.php');
                }
            } catch (PDOException $e) {
                // Show a generic error message instead of exposing database details to the visitor.
                $error = 'Unable to log in right now. Please try again later.';
            }
        }
    }
}

$pageTitle = 'Admin Login';
include __DIR__ . '/../includes/header.php';
?>

<!-- Admin login form and authentication interface. -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="admin-form">
                <h2 class="text-center mb-4">Admin Login</h2>

                <!-- Display authentication or validation errors when present. -->
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger alert-box"><?= e($error); ?></div>
                <?php endif; ?>

                <!-- Login form protected with a hidden CSRF token. -->
                <form method="POST" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" value="<?= isset($_POST['username']) ? e($_POST['username']) : ''; ?>" required <?= $isLockedOut ? 'disabled' : ''; ?>>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required <?= $isLockedOut ? 'disabled' : ''; ?>>
                    </div>

                    <!-- Disable the login button while the temporary lockout is active. -->
                    <button type="submit" class="btn btn-primary-custom w-100" <?= $isLockedOut ? 'disabled' : ''; ?>>Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
