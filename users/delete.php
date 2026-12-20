<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();

// Validate User ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

// Optional safety check: prevent deleting your own currently logged-in account
// (Update 'user_id' if your session key uses a different name)
if (isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] === $id) {
    header("Location: index.php?error=cannot_delete_self");
    exit;
}

// Delete user
$sql = "DELETE FROM users WHERE user_id = ?";

try {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $deleted = mysqli_stmt_affected_rows($stmt) > 0;

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if ($deleted) {
        header("Location: index.php?deleted=1");
    } else {
        header("Location: index.php?error=not_found");
    }
    exit;

} catch (mysqli_sql_exception $e) {
    mysqli_close($conn);

    // 1451 = Foreign key constraint violation (user is linked to other records)
    if ($e->getCode() === 1451) {
        header("Location: index.php?error=in_use");
    } else {
        header("Location: index.php?error=delete_failed");
    }
    exit;
}