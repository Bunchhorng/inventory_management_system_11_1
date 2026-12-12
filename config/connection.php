<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

function getDatabase() {
    $host = $_ENV['DB_HOST'];
    $user = $_ENV['DB_USER'];
    $pass = $_ENV['DB_PASS'];
    $db_name = $_ENV['DB_NAME'];

    $conn = mysqli_connect($host, $user, $pass, $db_name);

    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed.");
    }

    mysqli_set_charset($conn, "utf8mb4");

    return $conn;
}
