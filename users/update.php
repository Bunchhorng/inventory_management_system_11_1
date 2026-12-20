
<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();
$error = "";

// Get User ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Select User
$sql = "SELECT * FROM users WHERE user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$user) {
    http_response_code(404);
    exit("User not found.");
}

// Update User
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = trim($_POST['user_name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $status = $_POST['STATUS'] ?? "";
    $role = $_POST['ROLE'] ?? "";

    if (empty($username) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid username or email.";

    } elseif (!in_array($status, ["active", "inactive"], true)) {
        $error = "Invalid status.";

    } elseif (!in_array($role, ["admin", "staff", "teacher"], true)) {
        $error = "Invalid role.";

    } elseif ($password !== "" && strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";

    } else {

        // Password
        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
        } else {
            $password_hash = $user['password_hash'];
        }

        $sql = "UPDATE users SET
                    user_name = ?,
                    email = ?,
                    password_hash = ?,
                    STATUS = ?,
                    ROLE = ?
                WHERE user_id = ?";

        try {

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sssssi",
                $username,
                $email,
                $password_hash,
                $status,
                $role,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header("Location: index.php");
                exit;

            } else {
                $error = "Failed to update user.";
            }

        } catch (mysqli_sql_exception $e) {

            $error = $e->getCode() === 1062
                ? "Username or email already exists."
                : "Failed to update user.";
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
        <a href="user-list.html" class="btn btn-secondary">
            Back to User List
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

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
                        placeholder="Enter user name"
                        required
                        value="<?= htmlspecialchars($user['user_name']) ?>"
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
                        required
                        value="<?= htmlspecialchars($user['email']) ?>"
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
                        placeholder="Enter New password"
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
                        <option value="" selected disabled>Select status</option>
                        <option value="active"
                            <?= $user['STATUS'] === 'active' ? 'selected' : '' ?>>
                            Active
                        </option>

                        <option value="inactive"
                            <?= $user['STATUS'] === 'inactive' ? 'selected' : '' ?>>
                            Inactive
                        </option>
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
                        <option value="admin"
                            <?= $user['ROLE'] === 'admin' ? 'selected' : '' ?>>
                            Admin
                        </option>

                        <option value="staff"
                            <?= $user['ROLE'] === 'staff' ? 'selected' : '' ?>>
                            Staff
                        </option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="/../inventory_management/users/index.php" class="btn btn-secondary">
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


