<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();

$sql = "SELECT * FROM users ORDER BY user_id DESC";
$users = mysqli_query($conn, $sql);
$total_users = mysqli_num_rows($users);
?>

<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="flex-grow-1 p-4 bg-light min-vh-100">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h1 class="h3 fw-bold mb-1">User List</h1>
                    <p class="text-muted small mb-0">
                        Manage system accounts, roles, and statuses (<?= $total_users ?> total)
                    </p>
                </div>
                <a href="create.php" class="btn btn-primary px-3 shadow-sm">
                    + Add New User
                </a>
            </div>

            <!-- Feedback Alerts (auto-hide after 10 seconds, no X button) -->
            <?php if (isset($_GET['deleted'])): ?>
                <div id="flashAlert" class="alert alert-success fade show border-0 shadow-sm mb-4" role="alert">
                    User deleted successfully.
                </div>
            <?php elseif (isset($_GET['error'])): ?>
                <?php
                    $messages = [
                        'cannot_delete_self' => 'You cannot delete your own logged-in account.',
                        'not_found'          => 'User not found or already deleted.',
                        'in_use'             => 'Cannot delete this user because they are linked to other records.',
                        'delete_failed'      => 'Failed to delete user. Please try again.',
                    ];
                    $msg = $messages[$_GET['error']] ?? 'An error occurred.';
                ?>
                <div id="flashAlert" class="alert alert-danger fade show border-0 shadow-sm mb-4" role="alert">
                    <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th class="ps-4" style="width: 60px;">#</th>
                                <th>User</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th class="text-end pe-4" style="width: 160px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($total_users > 0): ?>
                                <?php $i = 1; ?>
                                <?php while ($user = mysqli_fetch_assoc($users)): ?>
                                    <?php
                                        $role = strtolower($user['ROLE'] ?? '');
                                        $role_class = match ($role) {
                                            'admin' => 'bg-primary bg-opacity-10 text-primary',
                                            'teacher' => 'bg-info bg-opacity-10 text-info',
                                            default => 'bg-secondary bg-opacity-10 text-secondary',
                                        };

                                        $status = strtolower($user['STATUS'] ?? '');
                                        $status_class = $status === 'active'
                                            ? 'bg-success bg-opacity-10 text-success'
                                            : 'bg-danger bg-opacity-10 text-danger';

                                        $initial = strtoupper(substr($user['user_name'] ?? '?', 0, 1));
                                        $created = !empty($user['created_at'])
                                            ? date('M j, Y', strtotime($user['created_at']))
                                            : '—';
                                    ?>
                                    <tr>
                                        <td class="ps-4 text-muted small"><?= $i++; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 38px; height: 38px;">
                                                    <?= $initial ?>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($user['user_name']); ?></div>
                                                    <div class="text-muted small"><?= htmlspecialchars($user['email']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-1 fw-medium <?= $role_class ?>">
                                                <?= htmlspecialchars(ucfirst($user['ROLE'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-1 fw-medium <?= $status_class ?>">
                                                <?= htmlspecialchars(ucfirst($user['STATUS'])); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small"><?= htmlspecialchars($created); ?></td>
                                        <td class="text-end pe-4">
                                            <div class="d-inline-flex gap-1">
                                                <a href="update.php?id=<?= (int) $user['user_id']; ?>"
                                                   class="btn btn-outline-warning btn-sm px-2">
                                                    Edit
                                                </a>
                                                <button type="button"
                                                        class="btn btn-outline-danger btn-sm px-2"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteUserModal"
                                                        data-user-id="<?= (int) $user['user_id']; ?>"
                                                        data-user-name="<?= htmlspecialchars($user['user_name'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <p class="mb-2 fw-medium">No users found.</p>
                                        <a href="create.php" class="btn btn-sm btn-primary">+ Add Your First User</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="deleteUserModalLabel">Delete User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-1">
                    Are you sure you want to delete <strong id="deleteUserName" class="text-dark"></strong>?
                </p>
                <p class="text-muted small mb-0">
                    This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">
                    Cancel
                </button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger px-3">
                    Yes, Delete
                </a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-hide flash alert after 10 seconds
    const flashAlert = document.getElementById('flashAlert');
    if (flashAlert) {
        history.replaceState(null, '', window.location.pathname);
        setTimeout(() => {
            flashAlert.classList.remove('show');
            setTimeout(() => flashAlert.remove(), 300);
        }, 10000);
    }

    // Populate Delete Confirmation Modal
    const deleteModal = document.getElementById('deleteUserModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const userName = button.getAttribute('data-user-name');

            document.getElementById('deleteUserName').textContent = userName;
            document.getElementById('confirmDeleteBtn').href = `delete.php?id=${encodeURIComponent(userId)}`;
        });
    }
</script>