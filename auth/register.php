<?php
    include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-center align-items-center min-vh-100">
    <form method="post" class="card p-5 w-50 shadow-lg">
        <h2 class="text-center fw-bold">Register Form</h2>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username">
        </div>
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control" name="email">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password">
        </div>
        <div class="d-flex justify-content-between gap-2">
            <button type="submit" class="btn btn-primary w-50">Create Account</button>
            <a href="../index.php" class="btn btn-secondary w-50">Cancel</a>
        </div>
    </form>
</div>


<?php

require_once __DIR__ . '/../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate input
    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($name) > 100 ||
        strlen($email) > 150 ||
        strlen($password) < 8
    ) {
        die("Please enter valid registration details. Password must be at least 8 characters.");
    }

    // Hash password
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Database connection
    $conn = getDatabase();

    // SQL query
    $query = "INSERT INTO users
              (user_name, email, password_hash)
              VALUES (?, ?, ?)";

    try {

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $name,
            $email,
            $hashedPassword,
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        // Redirect to login
        header("Location: login.php");
        exit;

    } catch (mysqli_sql_exception $e) {

        if ($e->getCode() == 1062) {
            echo "Email already exists!";
        } else {
            error_log($e->getMessage());
            echo "Registration failed. Please try again.";
        }

    }
}
?>
