
<?php

function getDatabase() {
    $host = "localhost";
    $user = "root";
    $pass = "LAla@5678";
    $db_name = "inventory_management";

    $conn = mysqli_connect($host, $user, $pass, $db_name);

    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed.");
    }

    mysqli_set_charset($conn, "utf8mb4");

    return $conn;
}
?>
