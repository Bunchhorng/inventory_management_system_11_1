<?php

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/connection.php";
require_once __DIR__ . "/../includes/functions.php";

$conn = getDatabase();
$error = "";

$id = filter_input(INPUT_GET, "category_id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Get category
$sql = "SELECT * FROM categories WHERE category_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$category) {
    http_response_code(404);
    exit("Category not found.");
}

$category_name = $category['category_name'];
$category_status = $category['STATUS'];

// Default form values
$form_category_name = $category_name;
$form_category_status = $category_status;

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $name = trim($_POST['category_name'] ?? '');
    $status = $_POST['status'] ?? '';

    // Keep submitted values
    $form_category_name = $name;
    $form_category_status = $status;

    if (empty($name)) {
        $error = "Category name is required!";
    } elseif (!in_array($status, ['active', 'inactive'], true)) {
        $error = "Invalid status!";
    } else {

        $sql = "UPDATE categories SET
                    category_name = ?,
                    status = ?
                WHERE category_id = ?";

        try {

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssi",
                $name,
                $status,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);
                mysqli_close($conn);

                header("Location: index.php?update=1");
                exit;

            }

            mysqli_stmt_close($stmt);
            $error = "Failed to update category.";

        } catch (mysqli_sql_exception $e) {

            $error = $e->getCode() === 1062
                ? "Category already exists."
                : "Failed to update category.";

        }
    }
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 p-lg-5 bg-light min-vh-100">
        <div class="container-fluid px-0">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item">
                                <a href="/inventory_management/categories/index.php" class="text-decoration-none">Categories</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Edit #<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?></li>
                        </ol>
                    </nav>
                    <h1 class="h2 fw-bold mb-0">Update Category</h1>
                </div>
                <a href="/inventory_management/categories/index.php" class="btn btn-outline-secondary btn-lg px-4 fs-6">
                    &larr; Back to Category List
                </a>
            </div>

            <!-- Error Alert (auto-hide after 10 seconds, no X button) -->
            <?php if ($error !== ''): ?>
                <div id="flashAlert" class="alert alert-danger fade show border-0 shadow-sm mb-4 py-3" role="alert">
                    <strong>Error:</strong> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <!-- Main Full-Width Card -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-4 px-4 px-lg-5">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 52px; height: 52px; font-size: 1.5rem;">
                            <i class="bi bi-folder2-open"></i>
                        </div>
                        <div>
                            <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($category_name, ENT_QUOTES, 'UTF-8') ?></h2>
                            <span class="text-muted">Category ID: #<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-lg-5">
                    <form action="" method="POST">

                        <div class="row g-4 mb-4">
                            <!-- Category Name -->
                            <div class="col-md-8">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="category_name" class="form-label fw-semibold mb-0">
                                        Category Name <span class="text-danger">*</span>
                                    </label>
                                    <span id="nameCharCount" class="text-muted small">
                                        <?= strlen($form_category_name) ?> / 100
                                    </span>
                                </div>
                                <input
                                    type="text"
                                    class="form-control form-control-lg"
                                    id="category_name"
                                    name="category_name"
                                    placeholder="Enter category name"
                                    maxlength="100"
                                    value="<?= htmlspecialchars($form_category_name, ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                    autofocus
                                >
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <label for="category_status" class="form-label fw-semibold mb-2">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select
                                    class="form-select form-select-lg"
                                    id="category_status"
                                    name="status"
                                    required
                                >
                                    <option value="active" <?= strtolower($form_category_status) === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= strtolower($form_category_status) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <p class="text-muted small mb-4">
                            Inactive categories remain saved in the system but won't appear for active selection when adding products.
                        </p>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                            <a href="/inventory_management/categories/index.php" class="btn btn-light border btn-lg px-4 fs-6">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-5 fs-6">
                                Save Changes
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    // Auto-hide error alert after 10 seconds
    const flashAlert = document.getElementById('flashAlert');
    if (flashAlert) {
        setTimeout(() => {
            flashAlert.classList.remove('show');
            setTimeout(() => flashAlert.remove(), 300);
        }, 10000);
    }

    // Live character counter for Category Name
    const nameInput = document.getElementById('category_name');
    const charCount = document.getElementById('nameCharCount');
    if (nameInput && charCount) {
        nameInput.addEventListener('input', function () {
            charCount.textContent = `${this.value.length} / 100`;
        });
    }
</script>