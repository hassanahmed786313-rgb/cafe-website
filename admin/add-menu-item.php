<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$csrfToken = generateCsrfToken();

$formCategoryId = 0;
$formName = '';
$formDescription = '';
$formPrice = '';
$formStatus = 'available';

try {
    $pdo = getDbConnection();

    $categoryStmt = $pdo->prepare(
        'SELECT id, name FROM categories ORDER BY name ASC'
    );
    $categoryStmt->execute();
    $categories = $categoryStmt->fetchAll();

} catch (PDOException $e) {
    $categories = [];
    $errors[] = 'Unable to load categories right now.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
    |--------------------------------------------------------------------------
    | CSRF validation
    |--------------------------------------------------------------------------
    */
    if (
        !isset($_POST['csrf_token']) ||
        !verifyCsrfToken($_POST['csrf_token'])
    ) {
        $errors[] = 'Invalid form request. Please try again.';
    } else {

        /*
        |--------------------------------------------------------------------------
        | Get submitted values
        |--------------------------------------------------------------------------
        */
        $formCategoryId = isset($_POST['category_id'])
            ? (int) $_POST['category_id']
            : 0;

        $formName = trim((string) ($_POST['name'] ?? ''));
        $formDescription = trim((string) ($_POST['description'] ?? ''));
        $formPrice = trim((string) ($_POST['price'] ?? ''));
        $formStatus = (string) ($_POST['status'] ?? 'available');

        $imageFile = $_FILES['image'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Category validation
        |--------------------------------------------------------------------------
        */
        if ($formCategoryId <= 0) {
            $errors[] = 'Please select a category.';
        } else {
            try {
                $categoryCheckStmt = $pdo->prepare(
                    'SELECT COUNT(*) FROM categories WHERE id = :id'
                );

                $categoryCheckStmt->execute([
                    ':id' => $formCategoryId
                ]);

                if ((int) $categoryCheckStmt->fetchColumn() === 0) {
                    $errors[] = 'Selected category does not exist.';
                }

            } catch (PDOException $e) {
                $errors[] = 'Unable to validate the selected category.';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Name validation
        |--------------------------------------------------------------------------
        */
        if ($formName === '') {
            $errors[] = 'Menu item name is required.';
        } elseif (strlen($formName) > 150) {
            $errors[] = 'Menu item name must be 150 characters or less.';
        }

        /*
        |--------------------------------------------------------------------------
        | Description validation
        |--------------------------------------------------------------------------
        */
        if ($formDescription === '') {
            $errors[] = 'Menu item description is required.';
        } elseif (strlen($formDescription) > 1000) {
            $errors[] = 'Menu item description must be 1000 characters or less.';
        }

        /*
        |--------------------------------------------------------------------------
        | Price validation
        |--------------------------------------------------------------------------
        */
        if (
            $formPrice === '' ||
            !is_numeric($formPrice) ||
            (float) $formPrice <= 0
        ) {
            $errors[] = 'Please enter a valid price greater than zero.';
        }

        /*
        |--------------------------------------------------------------------------
        | Status validation
        |--------------------------------------------------------------------------
        */
        if (!in_array($formStatus, ['available', 'unavailable'], true)) {
            $errors[] = 'Invalid status selected.';
        }

        /*
        |--------------------------------------------------------------------------
        | Image validation
        |--------------------------------------------------------------------------
        */
        $imageName = null;

        if (
            $imageFile !== null &&
            isset($imageFile['error']) &&
            $imageFile['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            if ($imageFile['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'There was a problem uploading the image.';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Upload image only after form validation
        |--------------------------------------------------------------------------
        */
        if (empty($errors) && $imageFile !== null) {

            if (
                isset($imageFile['error']) &&
                $imageFile['error'] === UPLOAD_ERR_OK
            ) {
                $uploadResult = saveUploadedMenuImage($imageFile);

                if (!$uploadResult['success']) {
                    $errors[] = $uploadResult['message'];
                } else {
                    $imageName = $uploadResult['filename'];
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Insert menu item
        |--------------------------------------------------------------------------
        */
        if (empty($errors)) {

            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO menu_items
                    (
                        category_id,
                        name,
                        description,
                        price,
                        image,
                        status
                    )
                    VALUES
                    (
                        :category_id,
                        :name,
                        :description,
                        :price,
                        :image,
                        :status
                    )'
                );

                $stmt->execute([
                    ':category_id' => $formCategoryId,
                    ':name' => $formName,
                    ':description' => $formDescription,
                    ':price' => $formPrice,
                    ':image' => $imageName,
                    ':status' => $formStatus,
                ]);

                setFlash(
                    'success_message',
                    'Menu item added successfully.'
                );

                redirect('/admin/menu-items.php');

            } catch (PDOException $e) {

                /*
                |--------------------------------------------------------------------------
                | Remove uploaded image if database insert fails
                |--------------------------------------------------------------------------
                */
                if (!empty($imageName)) {
                    deleteImageFile($imageName);
                }

                $errors[] = 'Unable to add menu item right now.';
            }
        }
    }
}

$pageTitle = 'Add Menu Item';
include __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <div class="container-fluid">
        <div class="row g-0">

            <aside class="col-lg-3 admin-sidebar">

                <a
                    href="<?= url('admin/dashboard.php') ?>"
                    class="brand"
                >
                    Café Aurora
                </a>

                <button
                    type="button"
                    class="admin-nav-toggle"
                    id="adminNavToggle"
                    aria-expanded="false"
                    aria-controls="adminNavLinks"
                >
                    <i class="bi bi-list"></i> Menu
                </button>

                <nav
                    class="nav flex-column"
                    id="adminNavLinks"
                >
                    <a
                        class="nav-link"
                        href="<?= url('admin/dashboard.php') ?>"
                    >
                        Dashboard
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('admin/categories.php') ?>"
                    >
                        Categories
                    </a>

                    <a
                        class="nav-link active"
                        href="<?= url('admin/menu-items.php') ?>"
                    >
                        Menu Items
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('admin/orders.php') ?>"
                    >
                        Orders
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('admin/messages.php') ?>"
                    >
                        Messages
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('admin/logout.php') ?>"
                    >
                        Logout
                    </a>

                    <a
                        class="nav-link"
                        href="<?= url('index.php') ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        View Website
                    </a>
                </nav>

            </aside>

            <main class="col-lg-9 admin-main">

                <div class="page-header">

                    <div>
                        <p class="text-uppercase text-warning fw-bold mb-1">
                            Add
                        </p>

                        <h1 class="section-title mb-0">
                            Menu Item
                        </h1>
                    </div>

                    <a
                        href="<?= url('admin/menu-items.php') ?>"
                        class="btn btn-outline-dark"
                    >
                        Back
                    </a>

                </div>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger alert-box mb-3">

                        <ul class="mb-0">

                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?= e($error); ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                <?php endif; ?>

                <form
                    method="POST"
                    class="category-form"
                    enctype="multipart/form-data"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($csrfToken); ?>"
                    >

                    <div class="row g-3">

                        <!-- Category -->
                        <div class="col-md-6">

                            <label
                                for="category_id"
                                class="form-label"
                            >
                                Category
                            </label>

                            <select
                                id="category_id"
                                name="category_id"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Select category
                                </option>

                                <?php foreach ($categories as $category): ?>

                                    <option
                                        value="<?= (int) $category['id']; ?>"
                                        <?= $formCategoryId === (int) $category['id'] ? 'selected' : ''; ?>
                                    >
                                        <?= e($category['name']); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- Name -->
                        <div class="col-md-6">

                            <label
                                for="name"
                                class="form-label"
                            >
                                Name
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                maxlength="150"
                                value="<?= e($formName); ?>"
                                required
                            >

                        </div>

                        <!-- Description -->
                        <div class="col-12">

                            <label
                                for="description"
                                class="form-label"
                            >
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                class="form-control"
                                rows="4"
                                maxlength="1000"
                                required
                            ><?= e($formDescription); ?></textarea>

                        </div>

                        <!-- Price -->
                        <div class="col-md-6">

                            <label
                                for="price"
                                class="form-label"
                            >
                                Price
                            </label>

                            <input
                                type="number"
                                id="price"
                                name="price"
                                class="form-control"
                                step="0.01"
                                min="0.01"
                                value="<?= e($formPrice); ?>"
                                required
                            >

                        </div>

                        <!-- Status -->
                        <div class="col-md-6">

                            <label
                                for="status"
                                class="form-label"
                            >
                                Status
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="form-select"
                                required
                            >

                                <option
                                    value="available"
                                    <?= $formStatus === 'available' ? 'selected' : ''; ?>
                                >
                                    Available
                                </option>

                                <option
                                    value="unavailable"
                                    <?= $formStatus === 'unavailable' ? 'selected' : ''; ?>
                                >
                                    Unavailable
                                </option>

                            </select>

                        </div>

                        <!-- Image -->
                        <div class="col-12">

                            <label
                                for="image"
                                class="form-label"
                            >
                                Image
                            </label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp"
                            >

                            <div class="form-text">
                                Supported formats: JPG, PNG and WebP.
                            </div>

                        </div>

                    </div>

                    <div class="d-flex gap-2 mt-4">

                        <button
                            type="submit"
                            class="btn btn-primary-custom"
                        >
                            Save Item
                        </button>

                        <a
                            href="<?= url('admin/menu-items.php') ?>"
                            class="btn btn-outline-dark"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </main>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
