<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

// Make mysqli throw exceptions on every PHP version (PHP < 8.1 fails silently otherwise)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /inventory_management/categories/index.php');
    exit;
}

$rawId = $_POST['category_id'] ?? '';
$categoryId = filter_var($rawId, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($categoryId === false || $categoryId === null) {
    header('Location: /inventory_management/categories/index.php?error=invalid_id');
    exit;
}

$conn = null;
$stmt = null;

try {
    $conn = getDatabase();
    $stmt = mysqli_prepare($conn, 'DELETE FROM categories WHERE category_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $categoryId);
    mysqli_stmt_execute($stmt);

    $deleted = mysqli_stmt_affected_rows($stmt) > 0;
    $query = $deleted ? 'deleted=1' : 'error=not_found';

    header('Location: /inventory_management/categories/index.php?' . $query);
    exit;
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());

    // MySQL error 1451: Cannot delete or update a parent row (foreign key constraint)
    if ((int) $e->getCode() === 1451) {
        header('Location: /inventory_management/categories/index.php?error=in_use');
        exit;
    }

    header('Location: /inventory_management/categories/index.php?error=delete_failed');
    exit;
} finally {
    if ($stmt instanceof mysqli_stmt) {
        mysqli_stmt_close($stmt);
    }
    if ($conn instanceof mysqli) {
        mysqli_close($conn);
    }
}