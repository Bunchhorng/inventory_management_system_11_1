<?php

function getDatabase() {

    // Load environment variables
    $env = parse_ini_file(__DIR__ . '/.env', false, INI_SCANNER_RAW);

    if ($env === false) {
        die("Environment file not found.");
    }

    $host = $env['DB_HOST'];
    $user = $env['DB_USER'];
    $pass = $env['DB_PASS'];
    $db_name = $env['DB_NAME'];

    // Connect to database
    $conn = mysqli_connect($host, $user, $pass, $db_name);

    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed.");
    }

    mysqli_set_charset($conn, "utf8mb4");

    return $conn;
}

?>
