
<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

// $conn = getDatabase();
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center">
        <h1 class="fw-bold">Product List</h1>

        <a href="/inventory_management/products/create.php"
           class="btn btn-primary">
            + Add New Product
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center mt-3 align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Category ID</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>iPhone 15 Pro</td>
                    <td>1</td>
                    <td>Apple Smartphone</td>
                    <td>$999.00</td>
                    <td>20</td>
                    <td>
                        <span class="badge bg-success">
                            Active
                        </span>
                    </td>
                    <td>09 Dec 2026</td>
                    <td>09 Dec 2026</td>
                    <td>
                        <a href="/inventory_management/products/update.php?pro_id=1"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <button type="button"
                                class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </td>
                </tr>
            </tbody>

        </table>
    </div>

</main>
</div>


