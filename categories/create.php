<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

// Make mysqli throw exceptions on every PHP version (PHP < 8.1 fails silently otherwise)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryName = trim($_POST['category_name'] ?? '');
    $status = $_POST['category_status'] ?? '';

    $nameLength = function_exists('mb_strlen')
        ? mb_strlen($categoryName, 'UTF-8')
        : strlen($categoryName);

    if ($categoryName === '' || $nameLength > 100 || !in_array($status, ['active', 'inactive'], true)) {
        $error = 'Please provide a category name (max 100 characters) and a valid status.';
    } else {
        $conn = null;
        $stmt = null;

        try {
            $conn = getDatabase();
            $stmt = mysqli_prepare(
                $conn,
                'INSERT INTO categories (category_name, category_status) VALUES (?, ?)'
            );
            mysqli_stmt_bind_param($stmt, 'ss', $categoryName, $status);
            mysqli_stmt_execute($stmt);

            header('Location: /inventory_management/categories/index.php?created=1');
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = 'Unable to create category. Please try again.';
        } finally {
            if ($stmt instanceof mysqli_stmt) {
                mysqli_stmt_close($stmt);
            }
            if ($conn instanceof mysqli) {
                mysqli_close($conn);
            }
        }
    }
}

$selectedStatus = $_POST['category_status'] ?? 'active';
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Create New Category</h1>
        <a href="/inventory_management/categories/index.php" class="btn btn-secondary">
            Back to Category List
        </a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form action="" method="POST">

                <!-- Category Name -->
                <div class="mb-3">
                    <label for="category_name" class="form-label">
                        Category Name
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="category_name"
                        name="category_name"
                        placeholder="Enter category name"
                        maxlength="100"
                        value="<?= htmlspecialchars($_POST['category_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="category_status" class="form-label">
                        Status
                    </label>
                    <select
                        class="form-select"
                        id="category_status"
                        name="category_status"
                        required
                    >
                        <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $selectedStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="/inventory_management/categories/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Create Category
                    </button>
                </div>

            </form>

        </div>
    </div>

</main>
</div>