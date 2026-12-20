
<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();

$sql = "SELECT * FROM users ORDER BY user_id DESC";

$users = mysqli_query($conn, $sql);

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
                <th>Role</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
           <?php $i = 1; ?>

            <?php while ($user = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($user['user_name']); ?></td>
                    <td><?= htmlspecialchars($user['email']); ?></td>
                    <td><?= htmlspecialchars($user['ROLE']); ?></td>
                    <td><?= htmlspecialchars($user['STATUS']); ?></td>
                    <td><?= htmlspecialchars($user['created_at']); ?></td>
                    <td>
                        <a href="update.php?id=<?= (int) $user['user_id']; ?>"
                        class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <form action="delete.php" method="POST" class="d-inline">
                            <input type="hidden" name="id" value="<?= (int) $user['user_id'] ?>">

                            <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure to delete this user?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </main>
</div>


