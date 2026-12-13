<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';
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
                        required
                    >
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label">
                        Status
                    </label>
                    <select
                        class="form-select"
                        id="status"
                        name="status"
                        required
                    >
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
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