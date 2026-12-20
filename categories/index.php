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
        'SELECT category_id, category_name, status, created_at, updated_at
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

$total_categories = count($categories);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 bg-light min-vh-100">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h1 class="h3 fw-bold mb-1">Category List</h1>
                    <p class="text-muted small mb-0">
                        Organize your products into clear inventory categories (<?= $total_categories ?> total)
                    </p>
                </div>
                <a href="/inventory_management/categories/create.php"
                   class="btn btn-primary px-3 shadow-sm">
                    + Add New Category
                </a>
            </div>

            <!-- Feedback Alerts (auto-hide after 10 seconds, no X button) -->
            <?php if (isset($_GET['created'])): ?>
                <div id="flashAlert" class="alert alert-success fade show border-0 shadow-sm mb-4" role="alert">
                    Category created successfully.
                </div>
            <?php elseif (isset($_GET['updated'])): ?>
                <div id="flashAlert" class="alert alert-success fade show border-0 shadow-sm mb-4" role="alert">
                    Category updated successfully.
                </div>
            <?php elseif (isset($_GET['deleted'])): ?>
                <div id="flashAlert" class="alert alert-success fade show border-0 shadow-sm mb-4" role="alert">
                    Category deleted successfully.
                </div>
            <?php elseif (isset($_GET['error'])): ?>
                <?php
                    $messages = [
                        'not_found'     => 'Category not found or already deleted.',
                        'in_use'        => 'Cannot delete this category because it is linked to existing products.',
                        'delete_failed' => 'Failed to delete category. Please try again.',
                    ];
                    $msg = $messages[$_GET['error']] ?? 'An error occurred.';
                ?>
                <div id="flashAlert" class="alert alert-danger fade show border-0 shadow-sm mb-4" role="alert">
                    <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th>Category Name</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th class="text-end pe-4" style="width: 160px;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if ($categoryListError !== ''): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-danger">
                                        <?= htmlspecialchars($categoryListError, ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                </tr>
                            <?php elseif (empty($categories)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <p class="mb-2 fw-medium">No categories found.</p>
                                        <a href="/inventory_management/categories/create.php" class="btn btn-sm btn-primary">
                                            + Add Your First Category
                                        </a>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $index => $category): ?>
                                    <?php
                                        $status = strtolower($category['status'] ?? '');
                                        $status_class = $status === 'active'
                                            ? 'bg-success bg-opacity-10 text-success'
                                            : 'bg-secondary bg-opacity-10 text-secondary';

                                        $created = !empty($category['created_at'])
                                            ? date('M j, Y', strtotime($category['created_at']))
                                            : '—';
                                        $updated = !empty($category['updated_at'])
                                            ? date('M j, Y', strtotime($category['updated_at']))
                                            : '—';
                                    ?>
                                    <tr>
                                        <td class="ps-4 text-muted small"><?= $index + 1 ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                                    <i class="bi bi-folder2-open"></i>
                                                </div>
                                                <span class="fw-semibold text-dark">
                                                    <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-1 fw-medium <?= $status_class ?>">
                                                <?= htmlspecialchars(ucfirst($category['status']), ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small"><?= htmlspecialchars($created, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-muted small"><?= htmlspecialchars($updated, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-end pe-4">
                                            <div class="d-inline-flex gap-1">
                                                <a href="/inventory_management/categories/update.php?category_id=<?= (int) $category['category_id'] ?>"
                                                   class="btn btn-outline-warning btn-sm px-2">
                                                    Edit
                                                </a>
                                                <button type="button"
                                                        class="btn btn-outline-danger btn-sm px-2 delete-category-btn"
                                                        data-category-id="<?= (int) $category['category_id'] ?>"
                                                        data-category-name="<?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?>">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="deleteCategoryModalLabel">Delete Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-1">
                    Are you sure you want to delete <strong id="deleteCategoryName" class="text-dark"></strong>?
                </p>
                <p class="text-muted small mb-0">
                    This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">
                    Cancel
                </button>
                <a href="#" id="confirmDeleteCategoryBtn" class="btn btn-danger px-3">
                    Yes, Delete
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-hide flash alert after 10 seconds
    const flashAlert = document.getElementById('flashAlert');
    if (flashAlert) {
        history.replaceState(null, '', window.location.pathname);
        setTimeout(() => {
            flashAlert.classList.remove('show');
            setTimeout(() => flashAlert.remove(), 300);
        }, 10000);
    }

    // Handle Delete button click (works with or without Bootstrap JS)
    const deleteModalEl = document.getElementById('deleteCategoryModal');
    const deleteCategoryNameEl = document.getElementById('deleteCategoryName');
    const confirmDeleteBtn = document.getElementById('confirmDeleteCategoryBtn');

    document.querySelectorAll('.delete-category-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const categoryId = this.getAttribute('data-category-id');
            const categoryName = this.getAttribute('data-category-name');
            const deleteUrl = `/inventory_management/categories/delete.php?category_id=${encodeURIComponent(categoryId)}`;

            if (window.bootstrap && window.bootstrap.Modal) {
                deleteCategoryNameEl.textContent = categoryName;
                confirmDeleteBtn.href = deleteUrl;
                bootstrap.Modal.getOrCreateInstance(deleteModalEl).show();
            } else {
                if (confirm(`Are you sure you want to delete "${categoryName}"?`)) {
                    window.location.href = deleteUrl;
                }
            }
        });
    });
</script>