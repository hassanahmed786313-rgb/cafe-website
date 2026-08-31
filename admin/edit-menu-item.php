<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    setFlash('error_message', 'Invalid menu item selected.');
    redirect('/admin/menu-items.php');
}

$errors = [];
$csrfToken = generateCsrfToken();

try {
    $pdo = getDbConnection();

    // Load categories
    $categoryStmt = $pdo->prepare(
        'SELECT id, name FROM categories ORDER BY name ASC'
    );
    $categoryStmt->execute();
    $categories = $categoryStmt->fetchAll();

    // Load menu item
    $itemStmt = $pdo->prepare(
        'SELECT id, category_id, name, description, price, image, status
         FROM menu_items
         WHERE id = :id
         LIMIT 1'
    );
    $itemStmt->execute([':id' => $id]);
    $item = $itemStmt->fetch();

    if (!$item) {
        setFlash('error_message', 'Menu item not found.');
        redirect('/admin/menu-items.php');
    }

} catch (PDOException $e) {
    setFlash('error_message', 'Unable to load menu item.');
    redirect('/admin/menu-items.php');
}

/*
|--------------------------------------------------------------------------
| Default form values
|--------------------------------------------------------------------------
*/
$formCategoryId = (int) $item['category_id'];
$formName = $item['name'];
$formDescription = $item['description'];
$formPrice = number_format((float) $item['price'], 2, '.', '');
$formStatus = $item['status'];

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
        $formStatus = (string) ($_POST['status'] ?? '');

        $newImage = $_FILES['image'] ?? null;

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
        $hasNewImage = false;

        if (
            $newImage !== null &&
            isset($newImage['error']) &&
            $newImage['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            if ($newImage['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'There was a problem uploading the new image.';
            } else {
                $hasNewImage = true;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Save image only AFTER all normal validation passes
        |--------------------------------------------------------------------------
        */
        $newImageFilename = $item['image'];

        if (empty($errors) && $hasNewImage) {
            $uploadResult = saveUploadedMenuImage($newImage);

            if (!$uploadResult['success']) {
                $errors[] = $uploadResult['message'];
            } else {
                $newImageFilename = $uploadResult['filename'];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update database
        |--------------------------------------------------------------------------
        */
        if (empty($errors)) {
            try {
                $updateStmt = $pdo->prepare(
                    'UPDATE menu_items
                     SET category_id = :category_id,
                         name = :name,
                         description = :description,
                         price = :price,
                         image = :image,
                         status = :status
                     WHERE id = :id'
                );

                $updateStmt->execute([
                    ':category_id' => $formCategoryId,
                    ':name' => $formName,
                    ':description' => $formDescription,
                    ':price' => $formPrice,
                    ':image' => $newImageFilename,
                    ':status' => $formStatus,
                    ':id' => $id,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Delete old image only after successful database update
                |--------------------------------------------------------------------------
                */
                if (
                    $hasNewImage &&
                    !empty($item['image']) &&
                    $item['image'] !== $newImageFilename
                ) {
                    deleteImageFile($item['image']);
                }

                setFlash(
                    'success_message',
                    'Menu item updated successfully.'
                );

                redirect('/admin/menu-items.php');

            } catch (PDOException $e) {

                /*
                |--------------------------------------------------------------------------
                | Remove newly uploaded image if database update failed
                |--------------------------------------------------------------------------
                */
                if (
                    $hasNewImage &&
                    !empty($newImageFilename) &&
                    $newImageFilename !== $item['image']
                ) {
                    deleteImageFile($newImageFilename);
                }

                $errors[] = 'Unable to update menu item right now.';
            }
        }
    }
}

$pageTitle = 'Edit Menu Item';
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
                            Edit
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
                                    Select Category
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
                                Replace Image
                            </label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp"
                            >

                            <div class="form-text">
                                Leave empty to keep the current image.
                            </div>

                            <?php if (!empty($item['image'])): ?>

                                <div class="mt-3">

                                    <p class="small text-muted mb-2">
                                        Current Image
                                    </p>

                                    <img
                                        src="<?= e(url('uploads/menu/' . $item['image'])); ?>"
                                        alt="<?= e($item['name']); ?>"
                                        style="width: 140px; height: 140px; object-fit: cover; border-radius: 16px;"
                                    >

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                    <div class="d-flex gap-2 mt-4">

                        <button
                            type="submit"
                            class="btn btn-primary-custom"
                        >
                            Update Item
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