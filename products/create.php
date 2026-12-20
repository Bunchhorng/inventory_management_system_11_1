
<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error = '';
$categories = [];
$conn = null;
$uploadedImagePath = null;

try {

    $conn = getDatabase();

    // Get active categories
    $sql = "SELECT category_id, category_name
            FROM categories
            WHERE STATUS = 'active'
            ORDER BY category_name";

    $result = mysqli_query($conn, $sql);

    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_free_result($result);

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Get form data
        $categoryInput = $_POST['category_id'] ?? '';
        $name = is_string($_POST['pro_name'] ?? null)
            ? trim($_POST['pro_name'])
            : '';

        $description = is_string($_POST['description'] ?? null)
            ? trim($_POST['description'])
            : '';

        $priceInput = $_POST['price'] ?? '';
        $quantityInput = $_POST['quantity'] ?? '';

        $categoryId = is_string($categoryInput)
            ? filter_var($categoryInput, FILTER_VALIDATE_INT)
            : false;

        $price = is_string($priceInput)
            ? filter_var($priceInput, FILTER_VALIDATE_FLOAT)
            : false;

        $quantity = is_string($quantityInput)
            ? filter_var($quantityInput, FILTER_VALIDATE_INT)
            : false;

        $status = is_string($_POST['STATUS'] ?? null)
            ? strtolower(trim($_POST['STATUS']))
            : '';

        $imageName = null;

        // Validate form data
        if (
            $categoryId === false || $categoryId === null || $categoryId <= 0 ||
            $name === '' ||
            $price === false || $price === null || $price < 0 ||
            $quantity === false || $quantity === null || $quantity < 0 ||
            !in_array($status, ['active', 'inactive'], true)
        ) {

            $error = 'Please provide valid product details.';

        } else {

            // Verify category is active
            $checkSql = "SELECT category_id
                         FROM categories
                         WHERE category_id = ? AND STATUS = 'active'
                         LIMIT 1";

            $checkStmt = mysqli_prepare($conn, $checkSql);

            mysqli_stmt_bind_param($checkStmt, 'i', $categoryId);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);

            $categoryExists = mysqli_stmt_num_rows($checkStmt) > 0;

            mysqli_stmt_close($checkStmt);

            if (!$categoryExists) {
                $error = 'Selected category does not exist or is inactive.';
            }

            // =========================
            // IMAGE UPLOAD
            // =========================

            if (
                $error === '' &&
                isset($_FILES['image']) &&
                $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                $file = $_FILES['image'];

                // Check upload error
                if ($file['error'] !== UPLOAD_ERR_OK) {

                    $error = 'Image upload failed.';

                }
                // Check image size (5MB)
                elseif ($file['size'] > 5 * 1024 * 1024) {

                    $error = 'Image must be less than 5MB.';

                }
                // Verify uploaded file
                elseif (
                    !is_uploaded_file($file['tmp_name'])
                ) {

                    $error = 'Invalid uploaded image.';

                } else {

                    // Check MIME type
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($file['tmp_name']);

                    $imageInfo = @getimagesize($file['tmp_name']);

                    // Allowed image types
                    $allowedTypes = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (
                        $mime === false ||
                        !isset($allowedTypes[$mime]) ||
                        $imageInfo === false ||
                        $imageInfo['mime'] !== $mime
                    ) {

                        $error = 'Only JPG, PNG, and WEBP images are allowed.';

                    } else {

                        // Upload directory
                        $uploadDir = __DIR__ . '/../uploads/products/';

                        // Create folder if it does not exist
                        if (
                            !is_dir($uploadDir) &&
                            !mkdir($uploadDir, 0755, true) &&
                            !is_dir($uploadDir)
                        ) {

                            $error = 'Unable to create upload directory.';

                        } elseif (!is_writable($uploadDir)) {

                            $error = 'Upload directory is not writable.';

                        } else {

                            // Generate unique filename
                            $imageName = bin2hex(random_bytes(16))
                                . '.' . $allowedTypes[$mime];

                            $uploadedImagePath = $uploadDir . $imageName;

                            // Move image to upload folder
                            if (
                                !move_uploaded_file(
                                    $file['tmp_name'],
                                    $uploadedImagePath
                                )
                            ) {

                                $error = 'Unable to save product image.';
                                $uploadedImagePath = null;
                                $imageName = null;
                            }
                        }
                    }
                }
            }

            // =========================
            // INSERT PRODUCT
            // =========================

            if ($error === '') {

                $sql = "INSERT INTO products
                        (
                            category_id,
                            pro_name,
                            decription,
                            image,
                            price,
                            quantity,
                            STATUS
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    'isssdis',
                    $categoryId,
                    $name,
                    $description,
                    $imageName,
                    $price,
                    $quantity,
                    $status
                );

                mysqli_stmt_execute($stmt);

                mysqli_stmt_close($stmt);

                // Close database connection
                mysqli_close($conn);
                $conn = null;

                // Redirect after successful insertion
                header('Location: /inventory_management/products/index.php?created=1');
                exit;
            }
        }
    }

} catch (Throwable $e) {

    // Remove uploaded image if database insertion fails
    if (
        $uploadedImagePath !== null &&
        is_file($uploadedImagePath)
    ) {
        unlink($uploadedImagePath);
    }

    error_log($e->getMessage());

    $error = 'Unable to create product. Please try again.';

}

// Close connection
if ($conn instanceof mysqli) {
    mysqli_close($conn);
}

// Preserve form values
$oldCategory = is_string($_POST['category_id'] ?? null)
    ? $_POST['category_id']
    : '';

$oldName = is_string($_POST['pro_name'] ?? null)
    ? $_POST['pro_name']
    : '';

$oldDescription = is_string($_POST['description'] ?? null)
    ? $_POST['description']
    : '';

$oldPrice = is_string($_POST['price'] ?? null)
    ? $_POST['price']
    : '';

$oldQuantity = is_string($_POST['quantity'] ?? null)
    ? $_POST['quantity']
    : '';

$oldStatus = is_string($_POST['STATUS'] ?? null)
    ? $_POST['STATUS']
    : 'active';

?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h1 class="fw-bold">Create New Product</h1>

            <a href="/inventory_management/products/index.php"
               class="btn btn-secondary">
                Back to Product List
            </a>

        </div>

        <!-- Error Message -->
        <?php if ($error !== ''): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>

        <!-- Create Product Form -->
        <div class="card shadow-sm">

            <div class="card-body p-4">

                <form method="POST" enctype="multipart/form-data">

                    <!-- Category -->
                    <div class="mb-3">

                        <label class="form-label" for="category_id">
                            Category
                        </label>

                        <select class="form-select"
                                id="category_id"
                                name="category_id"
                                required>

                            <option value="" disabled
                                <?= $oldCategory === '' ? 'selected' : '' ?>>
                                Select category
                            </option>

                            <?php foreach ($categories as $category): ?>

                                <option
                                    value="<?= (int) $category['category_id'] ?>"
                                    <?= $oldCategory === (string) $category['category_id'] ? 'selected' : '' ?>>

                                    <?= htmlspecialchars(
                                        $category['category_name'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- Product Name -->
                    <div class="mb-3">

                        <label class="form-label" for="pro_name">
                            Product Name
                        </label>

                        <input type="text"
                               class="form-control"
                               id="pro_name"
                               name="pro_name"
                               placeholder="Enter product name"
                               value="<?= htmlspecialchars($oldName, ENT_QUOTES, 'UTF-8') ?>"
                               required>

                    </div>

                    <!-- Product Image -->
                    <div class="mb-3">

                        <label class="form-label" for="image">
                            Product Image
                        </label>

                        <input type="file"
                               class="form-control"
                               id="image"
                               name="image"
                               accept="image/jpeg,image/png,image/webp">

                        <small class="text-muted">
                            Allowed: JPG, PNG, WEBP. Maximum size: 5MB.
                        </small>

                    </div>

                    <!-- Description -->
                    <div class="mb-3">

                        <label class="form-label" for="description">
                            Description
                        </label>

                        <textarea class="form-control"
                                  id="description"
                                  name="description"
                                  rows="3"
                                  placeholder="Enter product description"><?= htmlspecialchars($oldDescription, ENT_QUOTES, 'UTF-8') ?></textarea>

                    </div>

                    <!-- Price -->
                    <div class="mb-3">

                        <label class="form-label" for="price">
                            Price
                        </label>

                        <input type="number"
                               min="0"
                               step="0.01"
                               class="form-control"
                               id="price"
                               name="price"
                               placeholder="Enter price"
                               value="<?= htmlspecialchars($oldPrice, ENT_QUOTES, 'UTF-8') ?>"
                               required>

                    </div>

                    <!-- Quantity -->
                    <div class="mb-3">

                        <label class="form-label" for="quantity">
                            Quantity
                        </label>

                        <input type="number"
                               min="0"
                               step="1"
                               class="form-control"
                               id="quantity"
                               name="quantity"
                               placeholder="Enter quantity"
                               value="<?= htmlspecialchars($oldQuantity, ENT_QUOTES, 'UTF-8') ?>"
                               required>

                    </div>

                    <!-- Status -->
                    <div class="mb-4">

                        <label class="form-label" for="STATUS">
                            Status
                        </label>

                        <select class="form-select"
                                id="STATUS"
                                name="STATUS"
                                required>

                            <option value="active"
                                <?= $oldStatus === 'active' ? 'selected' : '' ?>>
                                Active
                            </option>

                            <option value="inactive"
                                <?= $oldStatus === 'inactive' ? 'selected' : '' ?>>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2">

                        <a href="/inventory_management/products/index.php"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i>
                            Create Product
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>
