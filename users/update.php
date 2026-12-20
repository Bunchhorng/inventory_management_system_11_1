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

// Keep existing values unless overridden by a failed POST submission
$form_username = $user['user_name'];
$form_email = $user['email'];
$form_status = $user['STATUS'];
$form_role = $user['ROLE'];

// Update User
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = trim($_POST['user_name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $status = $_POST['STATUS'] ?? "";
    $role = $_POST['ROLE'] ?? "";

    // Retain input on error
    $form_username = $username;
    $form_email = $email;
    $form_status = $status;
    $form_role = $role;

    if (empty($username) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid username or email.";
    } elseif (!in_array($status, ["active", "inactive"], true)) {
        $error = "Invalid status.";
    } elseif (!in_array($role, ["admin", "staff", "teacher"], true)) {
        $error = "Invalid role.";
    } elseif ($password !== "" && strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        $password_hash = !empty($password)
            ? password_hash($password, PASSWORD_DEFAULT)
            : $user['password_hash'];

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
                header("Location: index.php?updated=1");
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

    <main class="flex-grow-1 p-4 bg-light min-vh-100">
        <div class="container-fluid" style="max-width: 850px;">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1 small">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Users</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit #<?= htmlspecialchars($id) ?></li>
                        </ol>
                    </nav>
                    <h1 class="h3 fw-bold mb-0">Update User</h1>
                </div>
                <a href="index.php" class="btn btn-outline-secondary">
                    &larr; Back to User List
                </a>
            </div>

            <!-- Error Alert (auto-hide after 10 seconds) -->
            <?php if (!empty($error)): ?>
                <div id="flashAlert" class="alert alert-danger fade show shadow-sm border-0 mb-4" role="alert">
                    <strong>Error:</strong> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Main Card -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; font-size: 1.1rem;">
                            <?= strtoupper(substr($user['user_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h2 class="h6 fw-semibold mb-0"><?= htmlspecialchars($user['user_name']) ?></h2>
                            <span class="text-muted small">User ID: <?= htmlspecialchars($id) ?></span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form id="updateUserForm" action="" method="POST">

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
                                    required
                                    value="<?= htmlspecialchars($form_username) ?>"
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
                                    required
                                    value="<?= htmlspecialchars($form_email) ?>"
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
                                    <option value="" disabled <?= empty($form_role) ? 'selected' : '' ?>>Select role</option>
                                    <option value="admin" <?= $form_role === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="staff" <?= $form_role === 'staff' ? 'selected' : '' ?>>Staff</option>
                                    <option value="teacher" <?= $form_role === 'teacher' ? 'selected' : '' ?>>Teacher</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label fw-medium">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="status" name="STATUS" required>
                                    <option value="" disabled <?= empty($form_status) ? 'selected' : '' ?>>Select status</option>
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
                                New Password
                            </label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Leave blank to keep current password"
                                    minlength="8"
                                >
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    Show
                                </button>
                            </div>
                            <div class="form-text">Only fill this in if you want to change the password (minimum 8 characters).</div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">
                                Cancel
                            </a>
                            <button type="button" id="openSaveModalBtn" class="btn btn-primary px-4">
                                Save Changes
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- Save Changes Confirmation Modal -->
<div class="modal fade" id="saveUserModal" tabindex="-1" aria-labelledby="saveUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-primary" id="saveUserModalLabel">Confirm Changes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-2">
                    Are you sure you want to save changes for <strong id="saveUserNamePreview" class="text-dark"></strong>?
                </p>
                <div class="bg-light rounded-2 p-2 px-3 small text-muted">
                    <div><strong>Email:</strong> <span id="saveUserEmailPreview"></span></div>
                    <div><strong>Role:</strong> <span id="saveUserRolePreview"></span></div>
                    <div><strong>Status:</strong> <span id="saveUserStatusPreview"></span></div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="button" id="confirmSaveBtn" class="btn btn-primary px-4">
                    Yes, Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-hide error alert after 10 seconds
    const flashAlert = document.getElementById('flashAlert');
    if (flashAlert) {
        setTimeout(() => {
            flashAlert.classList.remove('show');
            setTimeout(() => flashAlert.remove(), 300);
        }, 10000);
    }

    // Show/Hide password toggle
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordInput = document.getElementById('password');
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        this.textContent = isPassword ? 'Hide' : 'Show';
    });

    // Save Changes confirmation modal (works with or without Bootstrap JS)
    const updateForm = document.getElementById('updateUserForm');
    const openSaveModalBtn = document.getElementById('openSaveModalBtn');
    const saveModalEl = document.getElementById('saveUserModal');
    const confirmSaveBtn = document.getElementById('confirmSaveBtn');

    openSaveModalBtn.addEventListener('click', function () {
        // Trigger native HTML5 validation first
        if (!updateForm.checkValidity()) {
            updateForm.reportValidity();
            return;
        }

        const username = document.getElementById('user_name').value.trim();
        const email = document.getElementById('email').value.trim();
        const roleSelect = document.getElementById('role');
        const statusSelect = document.getElementById('status');
        const roleText = roleSelect.options[roleSelect.selectedIndex]?.text || '';
        const statusText = statusSelect.options[statusSelect.selectedIndex]?.text || '';

        if (window.bootstrap && window.bootstrap.Modal) {
            document.getElementById('saveUserNamePreview').textContent = username;
            document.getElementById('saveUserEmailPreview').textContent = email;
            document.getElementById('saveUserRolePreview').textContent = roleText;
            document.getElementById('saveUserStatusPreview').textContent = statusText;
            bootstrap.Modal.getOrCreateInstance(saveModalEl).show();
        } else {
            if (confirm(`Are you sure you want to save changes for "${username}"?`)) {
                updateForm.submit();
            }
        }
    });

    confirmSaveBtn.addEventListener('click', function () {
        confirmSaveBtn.disabled = true;
        confirmSaveBtn.textContent = 'Saving...';
        updateForm.submit();
    });
</script>