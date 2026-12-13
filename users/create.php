<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$error = "";
$user_name = "";
$email = "";
$status = "";
$role = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $status = strtolower(trim($_POST['STATUS'] ?? ''));
    $role = strtolower(trim($_POST['ROLE'] ?? ''));

    $allowed_statuses = ['active', 'inactive'];
    $allowed_roles = ['admin', 'staff', 'teacher'];

    if ($user_name === '' || $email === '' || $password === '') {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif (!in_array($status, $allowed_statuses, true)) {
        $error = "Please select a valid status.";
    } elseif (!in_array($role, $allowed_roles, true)) {
        $error = "Please select a valid role.";
    } else {
        try {
            $conn = getDatabase();

            // Check if email already exists
            $checkQuery = "SELECT user_id FROM users WHERE user_email = ? LIMIT 1";
            $checkStmt = mysqli_prepare($conn, $checkQuery);
            mysqli_stmt_bind_param($checkStmt, "s", $email);
            mysqli_stmt_execute($checkStmt);
            $checkResult = mysqli_stmt_get_result($checkStmt);
            $existingUser = mysqli_fetch_assoc($checkResult);
            mysqli_stmt_close($checkStmt);

            if ($existingUser) {
                $error = "An account with that email already exists.";
                mysqli_close($conn);
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $insertQuery = "INSERT INTO users (
                                    user_name,
                                    user_email,
                                    password_hash,
                                    user_status,
                                    user_role
                                ) VALUES (?, ?, ?, ?, ?)";

                $insertStmt = mysqli_prepare($conn, $insertQuery);
                mysqli_stmt_bind_param(
                    $insertStmt,
                    "sssss",
                    $user_name,
                    $email,
                    $passwordHash,
                    $status,
                    $role
                );

                mysqli_stmt_execute($insertStmt);
                mysqli_stmt_close($insertStmt);
                mysqli_close($conn);

                header("Location: index.php?created=1");
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = "Could not create user. Please try again.";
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
            <a href="index.php" class="btn btn-secondary">
                Back to User List
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">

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
                            value="<?php echo htmlspecialchars($user_name, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="Enter user name"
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
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="Enter email"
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
                            <option value="" <?php echo $status === '' ? 'selected' : ''; ?> disabled>Select status</option>
                            <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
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
                            <option value="" <?php echo $role === '' ? 'selected' : ''; ?> disabled>Select role</option>
                            <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Admin</option>
                            <option value="staff" <?php echo $role === 'staff' ? 'selected' : ''; ?>>Staff</option>
                            <option value="teacher" <?php echo $role === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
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


