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

    if ($categoryName === '' || strlen($categoryName) > 100 || !in_array($status, ['active', 'inactive'], true)) {
        $error = 'Please provide a category name (max 100 characters) and a valid status.';
    } else {
        try {
            $conn = getDatabase();
            $stmt = mysqli_prepare(
                $conn,
                'INSERT INTO categories (category_name, STATUS) VALUES (?, ?)'
            );
            mysqli_stmt_bind_param($stmt, 'ss', $categoryName, $status);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            header('Location: /inventory_management/categories/index.php?created=1');
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = 'Unable to create category. Please try again.';
        }
    }
}

$selectedStatus = $_POST['category_status'] ?? 'active';
$categoryNameValue = $_POST['category_name'] ?? '';
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<style>
    .sf-cat-page {
        background: #f3f6fb;
        min-height: 100vh;
    }

    .sf-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .sf-section-title {
        font-size: 0.72rem;
        letter-spacing: 0.08em;
        color: #64748b;
    }

    .sf-input-wrap {
        position: relative;
    }

    .sf-input-wrap > i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1rem;
        pointer-events: none;
    }

    .sf-input-wrap .form-control,
    .sf-input-wrap .form-select {
        padding-left: 42px;
        border-color: #dce3ed;
        border-radius: 10px;
        font-size: 0.95rem;
    }

    .sf-input-wrap .form-control:focus,
    .sf-input-wrap .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .sf-input-wrap:focus-within > i {
        color: #2563eb;
    }

    .sf-preview-banner {
        background: #10223c;
        height: 74px;
        border-radius: 16px 16px 0 0;
    }

    .sf-preview-icon {
        width: 68px;
        height: 68px;
        border-radius: 18px;
        background: #2563eb;
        color: #ffffff;
        font-size: 1.7rem;
        border: 4px solid #ffffff;
        margin-top: -34px;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.28);
    }
</style>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 p-lg-5 sf-cat-page">
        <div class="container-fluid px-0">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1 small">
                            <li class="breadcrumb-item">
                                <a href="/inventory_management/categories/index.php" class="text-decoration-none">Categories</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Create New</li>
                        </ol>
                    </nav>
                    <h1 class="h2 fw-bold text-dark mb-0">Create New Category</h1>
                </div>
                <a href="/inventory_management/categories/index.php" class="btn btn-outline-secondary btn-lg px-4 fs-6">
                    <i class="bi bi-arrow-left me-1"></i> Back to Category List
                </a>
            </div>

            <!-- Error Alert (auto-hide after 10s, no X button) -->
            <?php if ($error !== ''): ?>
                <div id="flashAlert" class="alert alert-danger fade show border-0 shadow-sm rounded-3 mb-4 py-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <span><strong>Error:</strong> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endif; ?>

            <div class="row g-4 align-items-start">

                <!-- Left: Form Card (8 columns on desktop) -->
                <div class="col-xl-8">
                    <div class="sf-card overflow-hidden">
                        <div class="px-4 px-lg-5 py-4 border-bottom bg-white d-flex align-items-center gap-3">
                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 48px; height: 48px; font-size: 1.35rem;">
                                <i class="bi bi-folder-plus"></i>
                            </div>
                            <div>
                                <h2 class="h5 fw-bold mb-0">Category Information</h2>
                                <span class="text-muted small">Add a new category to keep your StockFlow inventory organized.</span>
                            </div>
                        </div>

                        <div class="p-4 p-lg-5">
                            <form action="" method="POST">

                                <div class="sf-section-title text-uppercase fw-bold mb-3">Details</div>
                                <div class="row g-4 mb-4">
                                    <!-- Category Name -->
                                    <div class="col-md-7">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label for="category_name" class="form-label fw-semibold mb-0">
                                                Category Name <span class="text-danger">*</span>
                                            </label>
                                            <span id="nameCharCount" class="text-muted small">
                                                <?= strlen($categoryNameValue) ?> / 100
                                            </span>
                                        </div>
                                        <div class="sf-input-wrap">
                                            <i class="bi bi-tag"></i>
                                            <input
                                                type="text"
                                                class="form-control form-control-lg"
                                                id="category_name"
                                                name="category_name"
                                                placeholder="e.g., Electronics, Office Supplies"
                                                maxlength="100"
                                                value="<?= htmlspecialchars($categoryNameValue, ENT_QUOTES, 'UTF-8') ?>"
                                                required
                                                autofocus
                                            >
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-5">
                                        <label for="category_status" class="form-label fw-semibold mb-1">
                                            Status <span class="text-danger">*</span>
                                        </label>
                                        <div class="sf-input-wrap">
                                            <i class="bi bi-toggle-on"></i>
                                            <select
                                                class="form-select form-select-lg"
                                                id="category_status"
                                                name="category_status"
                                                required
                                            >
                                                <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Active</option>
                                                <option value="inactive" <?= $selectedStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-muted small mb-4">
                                    Inactive categories remain saved in the system but won't appear for active selection when adding products.
                                </p>

                                <!-- Buttons -->
                                <div class="d-flex flex-wrap justify-content-end gap-3 pt-4 border-top">
                                    <a href="/inventory_management/categories/index.php" class="btn btn-light border btn-lg px-4 fs-6">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-lg px-5 fs-6">
                                        <i class="bi bi-check-lg me-1"></i> Create Category
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right: Live Category Preview (4 columns on desktop) -->
                <div class="col-xl-4">
                    <div class="sf-card overflow-hidden">
                        <div class="sf-preview-banner"></div>
                        <div class="px-4 pb-4 text-center">
                            <div class="sf-preview-icon d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="bi bi-folder2-open"></i>
                            </div>
                            <h3 id="previewName" class="h5 fw-bold text-dark mb-2">
                                <?= $categoryNameValue !== '' ? htmlspecialchars($categoryNameValue, ENT_QUOTES, 'UTF-8') : 'New Category' ?>
                            </h3>
                            <div class="mb-4">
                                <span id="previewStatus" class="badge rounded-pill px-3 py-2 <?= $selectedStatus === 'inactive' ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success' ?>">
                                    <?= $selectedStatus === 'inactive' ? 'Inactive' : 'Active' ?>
                                </span>
                            </div>

                            <div class="bg-light rounded-3 p-3 text-start small text-muted">
                                <div class="fw-semibold text-dark mb-2">
                                    <i class="bi bi-info-circle text-primary me-1"></i> Quick Tips
                                </div>
                                <ul class="mb-0 ps-3 d-flex flex-column gap-1">
                                    <li>Use short, clear names so staff can filter products quickly.</li>
                                    <li>Set status to <strong>Inactive</strong> to hide a category without deleting it.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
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

    // Live character counter & preview sync
    const nameInput = document.getElementById('category_name');
    const charCount = document.getElementById('nameCharCount');
    const previewName = document.getElementById('previewName');
    const statusSelect = document.getElementById('category_status');
    const previewStatus = document.getElementById('previewStatus');

    if (nameInput) {
        nameInput.addEventListener('input', function () {
            if (charCount) charCount.textContent = `${this.value.length} / 100`;
            if (previewName) previewName.textContent = this.value.trim() || 'New Category';
        });
    }

    if (statusSelect && previewStatus) {
        statusSelect.addEventListener('change', function () {
            const isInactive = this.value === 'inactive';
            previewStatus.textContent = isInactive ? 'Inactive' : 'Active';
            previewStatus.className = isInactive
                ? 'badge rounded-pill px-3 py-2 bg-danger bg-opacity-10 text-danger'
                : 'badge rounded-pill px-3 py-2 bg-success bg-opacity-10 text-success';
        });
    }
</script>