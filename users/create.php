<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();

$error = "";

// Keep submitted values if validation fails
$form_username = "";
$form_email = "";
$form_status = "";
$form_role = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $username = trim($_POST['user_name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $role = $_POST['ROLE'] ?? "";
    $status = $_POST['STATUS'] ?? "";

    $form_username = $username;
    $form_email = $email;
    $form_status = $status;
    $form_role = $role;

    if (
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($role) ||
        empty($status)
    ) {
        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 characters.";

    } elseif (!in_array($role, ['admin', 'staff'], true)) {

        $error = "Invalid role.";

    } elseif (!in_array($status, ['active', 'inactive'], true)) {

        $error = "Invalid status.";

    } else {

        $password_hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $query = "INSERT INTO users
                    (user_name, email, password_hash, STATUS, ROLE)
                  VALUES (?, ?, ?, ?, ?)";

        try {

            $stmt = mysqli_prepare($conn, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $username,
                $email,
                $password_hash,
                $status,
                $role
            );

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            header("Location: index.php");
            exit;

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() === 1062) {
                $error = "Username or email already exists.";
            } else {
                $error = "Failed to create user.";
            }
        }
    }
}

?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 bg-light min-vh-100">
        <div class="container-fluid" style="max-width: 850px;">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1 small">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Users</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Create New</li>
                        </ol>
                    </nav>
                    <h1 class="h3 fw-bold mb-0">Create New User</h1>
                </div>
                <a href="index.php" class="btn btn-outline-secondary">
                    &larr; Back to User List
                </a>
            </div>

            <!-- Error Alert -->
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                    <strong>Error:</strong> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Main Card -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h2 class="h6 fw-semibold mb-0">New Account Information</h2>
                    <span class="text-muted small">Fill out the details below to add a new user to the system.</span>
                </div>

                <div class="card-body p-4">
                    <form method="POST">

                        <!-- Account Details -->
                        <h3 class="h6 text-uppercase text-muted fw-bold mb-3 small" style="letter-spacing: 0.05em;">Account Details</h3>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="user_name" class="form-label fw-medium">
                                    User Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="user_name"
                                    name="user_name"
                                    placeholder="Enter user name"
                                    value="<?= htmlspecialchars($form_username, ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    placeholder="Enter email address"
                                    value="<?= htmlspecialchars($form_email, ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Role & Access -->
                        <h3 class="h6 text-uppercase text-muted fw-bold mb-3 small" style="letter-spacing: 0.05em;">Role &amp; Access</h3>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="role" class="form-label fw-medium">
                                    Role <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="role" name="ROLE" required>
                                    <option value="" disabled <?= $form_role === '' ? 'selected' : '' ?>>Select role</option>
                                    <option value="admin" <?= $form_role === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="staff" <?= $form_role === 'staff' ? 'selected' : '' ?>>Staff</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label fw-medium">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="status" name="STATUS" required>
                                    <option value="" disabled <?= $form_status === '' ? 'selected' : '' ?>>Select status</option>
                                    <option value="active" <?= $form_status === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= $form_status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Security -->
                        <h3 class="h6 text-uppercase text-muted fw-bold mb-3 small" style="letter-spacing: 0.05em;">Security</h3>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-medium">
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Enter password (min. 8 characters)"
                                    minlength="8"
                                    required
                                >
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    Show
                                </button>
                            </div>
                            <div class="form-text">Must be at least 8 characters long.</div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                Create User
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordInput = document.getElementById('password');
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        this.textContent = isPassword ? 'Hide' : 'Show';
    });
</script>