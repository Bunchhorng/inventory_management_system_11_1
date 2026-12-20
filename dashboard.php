<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/connection.php';
require_once __DIR__ . '/includes/functions.php';

// $conn = getDatabase();
$user_name = $_SESSION['user_name'] ?? 'Admin';
$user_role = $_SESSION['role'] ?? '';
?>

<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<style>
    .sf-dash-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        border: 1px solid #e2e8f0;
    }

    .sf-dash-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08) !important;
        border-color: #cbd5e1;
    }

    .sf-dash-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
    }

    .sf-dash-arrow {
        transition: transform 0.2s ease;
    }

    .sf-dash-card:hover .sf-dash-arrow {
        transform: translateX(4px);
    }
</style>

<div class="d-flex">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 bg-light min-vh-100">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h1 class="h3 fw-bold mb-1">Dashboard</h1>
                    <p class="text-muted small mb-0">
                        Welcome back, <strong class="text-dark"><?= htmlspecialchars($user_name) ?></strong>
                        <?php if ($user_role !== ''): ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary ms-1 rounded-pill">
                                <?= htmlspecialchars(ucfirst($user_role)) ?>
                            </span>
                        <?php endif; ?>
                    </p>
                </div>
                <span class="text-muted small">
                    <?= date('l, F j, Y') ?>
                </span>
            </div>

            <!-- Main Navigation Cards -->
            <div class="row g-4 mb-4">

                <!-- Users Card -->
                <div class="col-md-4">
                    <div class="card sf-dash-card shadow-sm rounded-3 h-100 position-relative bg-white">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="sf-dash-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <i class="bi bi-arrow-right text-muted sf-dash-arrow"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Users</h5>
                            <p class="text-muted small mb-3">
                                Manage system accounts, roles, and access statuses.
                            </p>
                            <a href="users/index.php" class="mt-auto text-primary text-decoration-none small fw-semibold stretched-link">
                                Open Users
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Categories Card -->
                <div class="col-md-4">
                    <div class="card sf-dash-card shadow-sm rounded-3 h-100 position-relative bg-white">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="sf-dash-icon bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-folder2-open"></i>
                                </div>
                                <i class="bi bi-arrow-right text-muted sf-dash-arrow"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Categories</h5>
                            <p class="text-muted small mb-3">
                                Organize your inventory with clear product categories.
                            </p>
                            <a href="categories/index.php" class="mt-auto text-success text-decoration-none small fw-semibold stretched-link">
                                Open Categories
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Products Card -->
                <div class="col-md-4">
                    <div class="card sf-dash-card shadow-sm rounded-3 h-100 position-relative bg-white">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="sf-dash-icon bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                                <i class="bi bi-arrow-right text-muted sf-dash-arrow"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Products</h5>
                            <p class="text-muted small mb-3">
                                Add, update, and monitor your product stock levels.
                            </p>
                            <a href="products/index.php" class="mt-auto text-warning text-decoration-none small fw-semibold stretched-link">
                                Open Products
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-body p-4">
                    <h2 class="h6 text-uppercase text-muted fw-bold mb-3 small" style="letter-spacing: 0.05em;">
                        Quick Actions
                    </h2>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="users/create.php" class="btn btn-outline-primary btn-sm px-3">
                            <i class="bi bi-person-plus me-1"></i> Add New User
                        </a>
                        <a href="categories/create.php" class="btn btn-outline-success btn-sm px-3">
                            <i class="bi bi-folder-plus me-1"></i> Add Category
                        </a>
                        <a href="products/create.php" class="btn btn-outline-secondary btn-sm px-3">
                            <i class="bi bi-plus-circle me-1"></i> Add Product
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>