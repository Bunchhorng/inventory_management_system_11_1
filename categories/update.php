<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
$categoryIdInput = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['category_id'] ?? '')
    : ($_GET['category_id'] ?? '');
$categoryId = filter_var($categoryIdInput, FILTER_VALIDATE_INT);
$category = null;

if ($categoryId === false || $categoryId < 1) {
    $error = 'Invalid category selected.';
} else {
    try {
        $conn = getDatabase();
        $stmt = mysqli_prepare(
            $conn,
            'SELECT category_id, category_name, STATUS
             FROM categories
             WHERE category_id = ?'
        );
        mysqli_stmt_bind_param($stmt, 'i', $categoryId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $category = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$category) {
            $error = 'Category not found.';
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryName = trim($_POST['category_name'] ?? '');
            $status = $_POST['category_status'] ?? '';

            if (
                $categoryName === ''
                || strlen($categoryName) > 100
                || !in_array($status, ['active', 'inactive'], true)
            ) {
                $error = 'Please provide a category name (max 100 characters) and a valid status.';
            } else {
                $stmt = mysqli_prepare(
                    $conn,
                    'UPDATE categories
                     SET category_name = ?, STATUS = ?
                     WHERE category_id = ?'
                );
                mysqli_stmt_bind_param($stmt, 'ssi', $categoryName, $status, $categoryId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                mysqli_close($conn);

                header('Location: /inventory_management/categories/index.php?updated=1');
                exit;
            }
        }

        mysqli_close($conn);
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $error = 'Unable to load or update this category. Please try again.';
    }
}

$categoryName = $_POST['category_name'] ?? ($category['category_name'] ?? '');
$selectedStatus = $_POST['category_status'] ?? ($category['STATUS'] ?? 'active');
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Update Category</h1>
        <a href="/inventory_management/categories/index.php" class="btn btn-secondary">
            Back to Category List
        </a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($category): ?>
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form action="" method="POST">
                <input type="hidden" name="category_id" value="<?= (int) $categoryId ?>">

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
                        value="<?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?>"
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
                        Update Category
                    </button>
                </div>

            </form>

        </div>
    </div>
    <?php endif; ?>

</main>
</div>