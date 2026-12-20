<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDatabase();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $id = (int) ($_POST['id'] ?? 0);

    $sql = "DELETE FROM users WHERE user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}

header("Location: index.php");
exit;

?>