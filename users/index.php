<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$users = [];
$userListError = '';

try {
    $conn = getDatabase();
    $result = mysqli_query(
        $conn,
        'SELECT user_id, user_name, email, ROLE, created_at
         FROM users
         ORDER BY user_id DESC'
    );
    $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    mysqli_close($conn);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $userListError = 'Unable to load users. Please try again.';
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fw-bold mb-0">User List</h1>
            <a href="/inventory_management/users/create.php" class="btn btn-primary">+ Add New User</a>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success mt-3" role="alert">
                <?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger mt-3" role="alert">
                <?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <table class="table table-bordered text-center mt-3 align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($userListError !== ''): ?>
                    <tr>
                        <td colspan="6" class="text-danger">
                            <?= htmlspecialchars($userListError, ENT_QUOTES, 'UTF-8') ?>
                        </td>
                    </tr>
                <?php elseif (empty($users)): ?>
                    <tr>
                        <td colspan="6">No users found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $index => $user): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($user['user_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($user['ROLE'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?= !empty($user['created_at'])
                                    ? htmlspecialchars(date('d M Y', strtotime($user['created_at'])), ENT_QUOTES, 'UTF-8')
                                    : '' ?>
                            </td>
                            <td>
                                <a href="/inventory_management/users/update.php?id=<?= (int) $user['user_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    onclick="confirmDelete(<?= (int) $user['user_id'] ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

<form id="deleteUserForm" method="POST" action="/inventory_management/users/delete.php" class="d-none">
    <input type="hidden" name="user_id" id="deleteUserId">
</form>

<script>
function confirmDelete(userId) {
    if (!confirm('Are you sure you want to delete this user?')) {
        return;
    }
    document.getElementById('deleteUserId').value = userId;
    document.getElementById('deleteUserForm').submit();
}
</script>

