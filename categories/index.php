
<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();

$sql = "SELECT * FROM users ORDER BY user_id DESC";


?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

        <div class="d-flex justify-content-between">
            <h1 class="fw-bold">Category List</h1>
            <a href="/../inventory_management/categories/create.php" class="btn btn-primary align-content-center">+Add New Category</a>
        </div>
        
        <table class="table table-bordered text-center mt-3 align-middle">
            <tr>
                <th>#</th>
                <th>Category_name</th>
                <th>Created_at</th>
                <th>Action</th>
            </tr>

            </table>
    </main>
</div>


