<?php

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../config/connection.php";

$conn = getDatabase();
$error = "";


$id = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php?error=invalid_id");
    exit;
}

try {
    $sql = "SELECT * FROM categories WHERE category_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, 'i', $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $category = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$category) {
        mysqli_close($conn);

        header("Location: index.php?error=not_found");
        exit;
    }
    $sql = "DELETE FROM categories WHERE category_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, 'i', $id);

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: index.php?deleted=1");
        exit;

    }

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    $error = $e->getCode() === 1451
        ? "Cannot delete category because it is being used by products."
        : "Failed to delete category.";

}

if ($conn) {
    mysqli_close($conn);
}

header("Location: index.php?error=delete_failed");
exit;

?>