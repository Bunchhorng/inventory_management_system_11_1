<?php

function getDatabase() {
    $host = "127.0.0.1";
    $port = 3307;
    $user = "root";
    $pass = "neng2025#$!";
    $db_name = "inventory_management";
    $port = "3309";

<<<<<<< HEAD
    $conn = mysqli_connect($host, $user, $pass, $db_name, $port);
=======
    $conn = mysqli_connect($host, $user, $pass,$db_name,$port);
>>>>>>> main

    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed.");
    }

    mysqli_set_charset($conn, "utf8mb4");

    return $conn;
<<<<<<< HEAD
}
=======
}

?>
>>>>>>> main
