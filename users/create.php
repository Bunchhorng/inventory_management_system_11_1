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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Create New User</h1>
        <a href="user-list.html" class="btn btn-secondary">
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
                        <option value="" selected disabled>Select role</option>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">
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


