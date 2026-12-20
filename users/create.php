
<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userName = trim($_POST['user_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $status = $_POST['STATUS'] ?? '';
    $role = $_POST['ROLE'] ?? '';

    if (
        $userName === ''
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 8
        || !in_array($status, ['active', 'inactive'], true)
        || !in_array($role, ['admin', 'staff', 'teacher'], true)
    ) {
        $error = 'Please provide valid user details.';
    } else {
        try {
            $conn = getDatabase();
            $stmt = mysqli_prepare(
                $conn,
                'INSERT INTO users (user_name, email, password_hash, STATUS, ROLE)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, 'sssss', $userName, $email, $passwordHash, $status, $role);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            header('Location: /inventory_management/users/index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = $e->getCode() === 1062
                ? 'A user with this email already exists.'
                : 'Unable to create user. Please try again.';
        }
    }
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Create New User</h1>
        <a href="/inventory_management/users/index.php" class="btn btn-secondary">
        <a href="/inventory_management/users/index.php" class="btn btn-secondary">
            Back to User List
        </a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form method="POST">

                <!-- User Name -->
                <div class="mb-3">
                    <label for="user_name" class="form-label">
                        User Name
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="user_name"
                        name="user_name"
                        placeholder="Enter user name"
                        value="<?= htmlspecialchars($_POST['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        value="<?= htmlspecialchars($_POST['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Enter email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        minlength="8"
                        required
                    >
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label for="status" class="form-label">
                        Status
                    </label>
                    <select
                        class="form-select"
                        id="status"
                        name="STATUS"
                        required
                    >
                        <option value="" selected disabled>Select status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <!-- Role -->
                <div class="mb-4">
                    <label for="role" class="form-label">
                        Role
                    </label>
                    <select
                        class="form-select"
                        id="role"
                        name="ROLE"
                        required
                    >
                        <option value="" selected disabled>Select role</option>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="/../inventory_management/users/index.php" class="btn btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Create User
                    </button>
                </div>

            </form>

        </div>
    </div>

</main>
</div>





