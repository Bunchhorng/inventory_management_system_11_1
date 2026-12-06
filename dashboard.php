
<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/connection.php';
require_once __DIR__ . '/includes/functions.php';

// $conn = getDatabase();
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

        <h2>Dashboard</h2>

        <p>Welcome to Inventory Management System!</p>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Users</h5>
                        <p>Manage system users</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Categories</h5>
                        <p>Manage categories</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Products</h5>
                        <p>Manage products</p>
                    </div>
                </div>
            </div>

        </div>

    </main>
</div>


