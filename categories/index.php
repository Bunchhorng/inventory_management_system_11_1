<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

// Make mysqli throw exceptions on every PHP version (PHP < 8.1 fails silently otherwise)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$categories = [];
$categoryListError = '';

try {
    $conn = getDatabase();
    $result = mysqli_query(
        $conn,
        'SELECT category_id, category_name, `STATUS` AS category_status,
                create_at AS created_at, updated_at
         FROM categories
         ORDER BY category_id DESC'
    );
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    mysqli_close($conn);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $categoryListError = 'Unable to load categories. Please try again.';
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

   <main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center">
        <h1 class="fw-bold">Category List</h1>

        <a href="/inventory_management/categories/create.php"
           class="btn btn-primary">
            + Add New Category
        </a>
    </div>

    <?php if (isset($_GET['created'])): ?>
        <div class="alert alert-success mt-3" role="alert">
            Category created successfully.
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered text-center mt-3 align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($categoryListError !== ''): ?>
                    <tr>
                        <td colspan="6" class="text-danger">
                            <?= htmlspecialchars($categoryListError, ENT_QUOTES, 'UTF-8') ?>
                        </td>
                    </tr>
                <?php elseif (empty($categories)): ?>
                    <tr>
                        <td colspan="6">No categories found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $index => $category): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="badge <?= $category['category_status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= htmlspecialchars(ucfirst($category['category_status']), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td>
                                <?= !empty($category['created_at'])
                                    ? htmlspecialchars(date('d M Y', strtotime($category['created_at'])), ENT_QUOTES, 'UTF-8')
                                    : '' ?>
                            </td>
                            <td>
                                <?= !empty($category['updated_at'])
                                    ? htmlspecialchars(date('d M Y', strtotime($category['updated_at'])), ENT_QUOTES, 'UTF-8')
                                    : '' ?>
                            </td>
                            <td>
                                <a href="/inventory_management/categories/update.php?category_id=<?= (int) $category['category_id'] ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <button type="button"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

</main>
</div>