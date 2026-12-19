<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$error = "";
$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$userId || $userId <= 0) {
    header("Location: index.php");
    exit;
}

$user_name = "";
$email = "";
$status = "";
$role = "";

try {
    $conn = getDatabase();
    $fetchQuery = "SELECT user_id, user_name, email, STATUS, ROLE
                   FROM users
                   WHERE user_id = ?
                   LIMIT 1";
    $fetchStmt = mysqli_prepare($conn, $fetchQuery);
    mysqli_stmt_bind_param($fetchStmt, "i", $userId);
    mysqli_stmt_execute($fetchStmt);
    $fetchResult = mysqli_stmt_get_result($fetchStmt);
    $currentUser = mysqli_fetch_assoc($fetchResult);
    mysqli_stmt_close($fetchStmt);
    mysqli_close($conn);

    if (!$currentUser) {
        header("Location: index.php");
        exit;
    }

    $user_name = $currentUser['user_name'];
    $email = $currentUser['email'];
    $status = strtolower($currentUser['STATUS']);
    $role = strtolower($currentUser['ROLE']);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $error = "Could not load user details.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $status = strtolower(trim($_POST['STATUS'] ?? ''));
    $role = strtolower(trim($_POST['ROLE'] ?? ''));

    $allowed_statuses = ['active', 'inactive'];
    $allowed_roles = ['admin', 'staff', 'teacher'];

    if ($user_name === '' || $email === '') {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== '' && strlen($password) < 8) {
        $error = "New password must be at least 8 characters long.";
    } elseif (!in_array($status, $allowed_statuses, true)) {
        $error = "Please select a valid status.";
    } elseif (!in_array($role, $allowed_roles, true)) {
        $error = "Please select a valid role.";
    } else {
        try {
            $conn = getDatabase();

            // Check if another user already uses this email
            $checkQuery = "SELECT user_id FROM users WHERE email = ? AND user_id <> ? LIMIT 1";
            $checkStmt = mysqli_prepare($conn, $checkQuery);
            mysqli_stmt_bind_param($checkStmt, "si", $email, $userId);
            mysqli_stmt_execute($checkStmt);
            $checkResult = mysqli_stmt_get_result($checkStmt);
            $duplicateUser = mysqli_fetch_assoc($checkResult);
            mysqli_stmt_close($checkStmt);

            if ($duplicateUser) {
                $error = "Another account already uses that email address.";
                mysqli_close($conn);
            } else {
                if ($password !== '') {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    $updateQuery = "UPDATE users
                                    SET user_name = ?,
                                        email = ?,
                                        password_hash = ?,
                                        STATUS = ?,
                                        ROLE = ?
                                    WHERE user_id = ?
                                    LIMIT 1";
                    $updateStmt = mysqli_prepare($conn, $updateQuery);
                    mysqli_stmt_bind_param(
                        $updateStmt,
                        "sssssi",
                        $user_name,
                        $email,
                        $passwordHash,
                        $status,
                        $role,
                        $userId
                    );
                } else {
                    $updateQuery = "UPDATE users
                                    SET user_name = ?,
                                        email = ?,
                                        STATUS = ?,
                                        ROLE = ?
                                    WHERE user_id = ?
                                    LIMIT 1";
                    $updateStmt = mysqli_prepare($conn, $updateQuery);
                    mysqli_stmt_bind_param(
                        $updateStmt,
                        "ssssi",
                        $user_name,
                        $email,
                        $status,
                        $role,
                        $userId
                    );
                }

                mysqli_stmt_execute($updateStmt);
                mysqli_stmt_close($updateStmt);
                mysqli_close($conn);

                header("Location: index.php?updated=1");
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = "Could not update user. Please try again.";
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
            <h1 class="fw-bold">Update User</h1>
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
                            New Password <span class="text-muted small">(leave blank to keep current password)</span>
                        </label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter new password (optional)"
                            minlength="8"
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
                        <a href="index.php" class="btn btn-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Update User
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </main>
</div>