<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

// Make mysqli throw exceptions on every PHP version (PHP < 8.1 fails silently otherwise)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error = '';
$notFound = false;

$rawId = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['category_id'] ?? '')
    : ($_GET['category_id'] ?? '');

$categoryId = filter_var($rawId, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($categoryId === false || $categoryId === null) {
    header('Location: /inventory_management/categories/index.php?error=invalid_id');
    exit;
}

$categoryName = '';
$selectedStatus = 'active';

$conn = null;
$stmt = null;

try {
    $conn = getDatabase();

    $stmt = mysqli_prepare(
        $conn,
        'SELECT category_id, category_name, category_status
         FROM categories
         WHERE category_id = ?'
    );
    mysqli_stmt_bind_param($stmt, 'i', $categoryId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $existing = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    mysqli_stmt_close($stmt);
    $stmt = null;

    if (!$existing) {
        $notFound = true;
    } else {
        $categoryName = (string) $existing['category_name'];
        $selectedStatus = in_array($existing['category_status'], ['active', 'inactive'], true)
            ? $existing['category_status']
            : 'active';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$notFound) {
        $submittedName = trim($_POST['category_name'] ?? '');
        $submittedStatus = $_POST['category_status'] ?? '';

        $nameLength = function_exists('mb_strlen')
            ? mb_strlen($submittedName, 'UTF-8')
            : strlen($submittedName);

        $categoryName = $submittedName;
        $selectedStatus = in_array($submittedStatus, ['active', 'inactive'], true)
            ? $submittedStatus
            : 'active';

        if ($submittedName === '' || $nameLength > 100 || !in_array($submittedStatus, ['active', 'inactive'], true)) {
            $error = 'Please provide a category name (max 100 characters) and a valid status.';
        } else {
            $stmt = mysqli_prepare(
                $conn,
                'UPDATE categories
                 SET category_name = ?, category_status = ?, updated_at = NOW()
                 WHERE category_id = ?'
            );
            mysqli_stmt_bind_param($stmt, 'ssi', $submittedName, $submittedStatus, $categoryId);
            mysqli_stmt_execute($stmt);

            header('Location: /inventory_management/categories/index.php?updated=1');
            exit;
        }
    }
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $error = 'Unable to update category. Please try again.';
} finally {
    if ($stmt instanceof mysqli_stmt) {
        mysqli_stmt_close($stmt);
    }
    if ($conn instanceof mysqli) {
        mysqli_close($conn);
    }
}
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

        <?php if ($notFound): ?>
            <div class="alert alert-warning" role="alert">
                Category not found.
            </div>
        <?php else: ?>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <form action="/inventory_management/categories/update.php?category_id=<?= (int) $categoryId ?>" method="POST">
                        <input type="hidden" name="category_id" value="<?= (int) $categoryId ?>">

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

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/inventory_management/categories/index.php" class="btn btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Save Changes
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        <?php endif; ?>

    </main>
</div>