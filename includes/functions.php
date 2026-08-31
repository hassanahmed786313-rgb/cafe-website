<?php
/**
 * Shared helper functions used across the whole site: output escaping,
 * redirects, session/flash messages, CSRF protection, and secure image
 * upload handling for menu items.
 */

/**
 * The path your site is served from, with no trailing slash.
 * - Local XAMPP in a subfolder:  '/cafe-website'
 * - Hosted at a domain root:     ''
 * This is the ONLY line you need to change when you move the site.
 */
define('BASE_URL', '');

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return $path === '' ? (BASE_URL === '' ? '/' : BASE_URL) : BASE_URL . '/' . $path;
}

/**
 * Safely escapes a value for HTML output (prevents XSS). Use this every
 * time a database value or user input is printed into a page.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Sends the browser to another URL and stops script execution.
 */
function redirect(string $path): void
{
    if (!headers_sent()) {
        header('Location: ' . (strpos($path, 'http') === 0 ? $path : url($path)));
    }
    exit;
}

/**
 * Checks whether the current visitor has an active admin session.
 */
function isAdminLoggedIn(): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        return false;
    }

    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Stores a one-time "flash" message in the session (e.g. "Category deleted"),
 * to be displayed on the very next page load and then discarded.
 */
function setFlash(string $key, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION[$key] = $message;
}

/**
 * Reads and clears a flash message set by setFlash(). Optionally can
 * immediately re-store a new message under the same key in one call.
 */
function flash(string $key, string $message = ''): ?string
{
    if (session_status() === PHP_SESSION_NONE) {
        return null;
    }

    if (!isset($_SESSION[$key])) {
        return null;
    }

    $value = $_SESSION[$key];
    unset($_SESSION[$key]);

    if ($message !== '') {
        $_SESSION[$key] = $message;
    }

    return $value;
}

/**
 * Returns the current script's filename (e.g. "index.php"), used to
 * highlight the active nav link in the header.
 */
function getPageName(): string
{
    $page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
    return strtolower($page);
}

/**
 * Validates an email address format (used on the contact form).
 */
function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Returns the current CSRF token for this session, generating a new
 * cryptographically random one the first time it's called.
 */
function generateCsrfToken(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * Checks a submitted CSRF token against the one stored in the session.
 * Uses hash_equals() for a timing-safe comparison.
 */
function verifyCsrfToken(string $token): bool
{
    if (session_status() === PHP_SESSION_NONE) {
        return false;
    }
    
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Forces a fresh CSRF token to be generated (called after login, for example,
 * so a token can't be reused across a privilege change).
 */
function regenerateCsrfToken(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Maps a real, detected MIME type to a safe file extension. Used so we
 * trust what the file actually IS, not just the extension the visitor
 * happened to name it.
 */
function getAllowedImageExtensionFromMime(string $mimeType): ?string
{
    $map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    return $map[$mimeType] ?? null;
}

/**
 * Builds a random, collision-safe filename for a stored upload, stripping
 * anything from the original name that isn't a plain letter/number/dash
 * (this is what prevents path-traversal or script-injection via filename).
 */
function generateSafeFileName(string $originalName, string $mimeType = ''): string
{
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $mimeExtension = getAllowedImageExtensionFromMime($mimeType);

    if ($mimeExtension !== null && $extension === '') {
        $extension = $mimeExtension;
    }

    if ($extension === '') {
        $extension = 'jpg';
    }

    $baseName = preg_replace('/[^A-Za-z0-9_-]+/', '-', pathinfo($originalName, PATHINFO_FILENAME));
    $baseName = trim($baseName, '-_');

    if ($baseName === '') {
        $baseName = 'upload';
    }

    return $baseName . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
}

/**
 * Runs a full security check on an uploaded image before it's trusted:
 * upload succeeded, came from a real HTTP upload (not a spoofed path),
 * is under the 2MB size limit, has a MIME type PHP's fileinfo extension
 * actually detects as an image (not just a renamed .php file), is a
 * genuinely decodable image, and the extension matches the real content.
 */
function validateImageUpload(array $file): array
{
    $result = ['valid' => false, 'message' => '', 'mime' => ''];

    if (!isset($file['name'], $file['tmp_name'], $file['size'], $file['error'])) {
        $result['message'] = 'Invalid image upload data.';
        return $result;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['message'] = 'Image upload failed.';
        return $result;
    }

    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        $result['message'] = 'The uploaded file is not valid.';
        return $result;
    }

    if ($file['size'] <= 0 || $file['size'] > 2 * 1024 * 1024) {
        $result['message'] = 'Image must be smaller than 2MB.';
        return $result;
    }

    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $detectedMime = strtolower((string) $finfo->file($file['tmp_name']));
    $result['mime'] = $detectedMime;

    if (!in_array($detectedMime, $allowedMimeTypes, true)) {
        $result['message'] = 'Only JPG, PNG, and WEBP images are allowed.';
        return $result;
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false || !isset($imageInfo[2])) {
        $result['message'] = 'The uploaded file is not a valid image.';
        return $result;
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $expectedExtension = getAllowedImageExtensionFromMime($detectedMime);

    if ($expectedExtension === null || !in_array($extension, $allowedExtensions, true)) {
        $result['message'] = 'File extension is not allowed.';
        return $result;
    }

    if ($extension !== $expectedExtension && $extension !== str_replace('jpg', 'jpeg', $expectedExtension)) {
        $result['message'] = 'The uploaded file extension does not match the detected image type.';
        return $result;
    }

    $result['valid'] = true;
    return $result;
}

/**
 * Validates and stores an uploaded menu item image on disk, returning
 * the generated filename to save in the database. This is the function
 * admin pages call directly — it wraps validateImageUpload() plus the
 * actual file move.
 */
function saveUploadedMenuImage(array $file): array
{
    $result = ['success' => false, 'filename' => '', 'message' => ''];

    $validation = validateImageUpload($file);
    if (!$validation['valid']) {
        $result['message'] = $validation['message'];
        return $result;
    }

    $uploadDir = __DIR__ . '/../uploads/menu';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            $result['message'] = 'Upload directory is not available.';
            return $result;
        }
    }

    @chmod($uploadDir, 0755);

    $safeName = generateSafeFileName($file['name'], $validation['mime']);
    $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $safeName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $result['message'] = 'Failed to store the uploaded image.';
        return $result;
    }

    $result['success'] = true;
    $result['filename'] = $safeName;
    return $result;
}

/**
 * Deletes a previously uploaded menu image by filename. Resolves the
 * real filesystem path and confirms it's still inside uploads/menu
 * before deleting — this is what stops a filename like "../../config/
 * database.php" from being used to delete files outside the upload folder.
 */
function deleteImageFile(?string $filename): bool
{
    if ($filename === null || trim($filename) === '') {
        return false;
    }

    $safeFile = basename($filename);
    $uploadDir = realpath(__DIR__ . '/../uploads/menu');
    if ($uploadDir === false) {
        return false;
    }

    $path = $uploadDir . DIRECTORY_SEPARATOR . $safeFile;
    $realPath = realpath($path);

    if ($realPath === false || strpos($realPath, $uploadDir . DIRECTORY_SEPARATOR) !== 0) {
        return false;
    }

    if (is_file($realPath)) {
        return unlink($realPath);
    }

    return false;
}