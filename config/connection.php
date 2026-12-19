<?php

function getDatabase() {
    $host = "127.0.0.1";
    $port = 3307; // Change to 3309 if your MySQL instance uses main's port
    $user = "root";
    $pass = "";
    $db_name = "inventory_management";

    $conn = mysqli_connect($host, $user, $pass, $db_name, $port);

    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed.");
    }

    mysqli_set_charset($conn, "utf8mb4");

    return $conn;
}
