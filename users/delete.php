<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

if (!$userId || $userId <= 0) {
    $_SESSION['flash_error'] = 'Invalid user ID.';
    header('Location: index.php');
    exit;
}

// Optional: prevent an admin from deleting their own active account
if (isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] === $userId) {
    $_SESSION['flash_error'] = 'You cannot delete your own account.';
    header('Location: index.php');
    exit;
}

$conn = null;
$stmt = null;

try {
    $conn = getDatabase();

    $stmt = mysqli_prepare($conn, 'DELETE FROM users WHERE user_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['flash_success'] = 'User deleted successfully.';
    } else {
        $_SESSION['flash_error'] = 'User not found.';
    }
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());

    if ((int) $e->getCode() === 1451) {
        $_SESSION['flash_error'] = 'Cannot delete this user because they have related records.';
    } else {
        $_SESSION['flash_error'] = 'Failed to delete user.';
    }
} finally {
    if ($stmt instanceof mysqli_stmt) {
        mysqli_stmt_close($stmt);
    }
    if ($conn instanceof mysqli) {
        mysqli_close($conn);
    }
}

header('Location: index.php');
exit;
