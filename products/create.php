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
            <h1 class="fw-bold">Create New Product</h1>
            <a href="/inventory_management/products/index.php" class="btn btn-secondary">
                Back to Product List
            </a>
        </div>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="pro_id" class="form-label">Product ID</label>
                        <input type="text" class="form-control" id="pro_id" name="pro_id" placeholder="Enter product ID" required>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category ID</label>
                        <input type="text" class="form-control" id="category_id" name="category_id" placeholder="Enter category ID" required>
                    </div>
                    <div class="mb-3">
                        <label for="pro_name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="pro_name" name="pro_name" placeholder="Enter product name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Enter price" required>
                    </div>
                    <div class="mb-3">
                        <label for="qty" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="qty" name="qty" placeholder="Enter quantity" required>
                    </div>
                    <div class="mb-3">
                        <label for="status_pro" class="form-label">Status</label>
                        <select class="form-select" id="status_pro" name="status_pro" required>
                            <option value="" selected disabled>Select status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="created_id" class="form-label">Created By</label>
                        <input type="text" class="form-control" id="created_id" name="created_id" placeholder="Enter created by ID">
                    </div>
                    <div class="mb-4">
                        <label for="updated_at" class="form-label">Updated At</label>
                        <input type="datetime-local" class="form-control" id="updated_at" name="updated_at">
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/inventory_management/products/index.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Product</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
