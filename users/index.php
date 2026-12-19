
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

        <div class="d-flex justify-content-between">
            <h1 class="fw-bold">User List</h1>
            <a href="/../inventory_management/users/create.php" class="btn btn-primary align-content-center">+Add New User</a>
        </div>
        
        <table class="table table-bordered text-center mt-3 align-middle">
            <tr>
                <th>#</th>
                <th>username</th>
                <th>Email</th>
                <th>role</th>
                <th>created</th>
                <th>Action</th>
            </tr>
           <tr>
            <td>001</td>
            <td>test</td>
            <td>test@gmail.com</td>
            <td>admin</td>
            <td>10.20.2026</td>
            <td>
                <a href="" class="btn btn-warning">Edit</a>
                <a href="" class="btn btn-danger">Delete</a>
            </td>
        </tr>
        </table>
    </main>
</div>


