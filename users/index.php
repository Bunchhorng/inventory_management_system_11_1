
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

        <div class="d-flex justify-content-between">
            <h1 class="fw-bold">User List</h1>
            <button class="btn btn-primary">+Add New User</button>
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
                <td>1</td>
                <td>Superman</td>
                <td>superman@gmail.com</td>
                <td>staff</td>
                <td>09 dec 2026</td>
                <td>
                    <button class="btn btn-warning">Edit</button>
                    <button class="btn btn-danger">Delete</button>
                </td>
            </tr>
        </table>
    </main>
</div>


