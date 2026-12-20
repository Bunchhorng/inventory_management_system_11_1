<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
if (!$categoryId || $categoryId < 1) {
    header('Location: /inventory_management/categories/index.php');
    exit;
}

$error = '';
$category = null;

try {
    $conn = getDatabase();
    $stmt = mysqli_prepare($conn, 'SELECT category_id, category_name, STATUS FROM categories WHERE category_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $categoryId);
    mysqli_stmt_execute($stmt);
    $category = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$category) {
        mysqli_close($conn);
        http_response_code(404);
        exit('Category not found.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $categoryName = trim($_POST['category_name'] ?? '');
        $status = strtolower(trim($_POST['STATUS'] ?? ''));

        if ($categoryName === '' || strlen($categoryName) > 100) {
            $error = 'Please provide a category name of up to 100 characters.';
        } elseif (!in_array($status, ['active', 'inactive'], true)) {
            $error = 'Please select a valid status.';
        } else {
            $stmt = mysqli_prepare($conn, 'UPDATE categories SET category_name = ?, STATUS = ? WHERE category_id = ?');
            mysqli_stmt_bind_param($stmt, 'ssi', $categoryName, $status, $categoryId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header('Location: /inventory_management/categories/index.php?updated=1');
            exit;
        }

        $category['category_name'] = $categoryName;
        $category['STATUS'] = $status;
    }

    mysqli_close($conn);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $error = 'Unable to update category. Please try again.';
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold">Update Category</h1>
            <a href="/inventory_management/categories/index.php" class="btn btn-secondary">Back to Category List</a>
        </div>
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <div class="card shadow-sm"><div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label for="category_name" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="category_name" name="category_name" maxlength="100" required value="<?= htmlspecialchars($category['category_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="mb-4">
                    <label for="STATUS" class="form-label">Status</label>
                    <select class="form-select" id="STATUS" name="STATUS" required>
                        <option value="active" <?= ($category['STATUS'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($category['STATUS'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="/inventory_management/categories/index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div></div>
    </main>
</div>
