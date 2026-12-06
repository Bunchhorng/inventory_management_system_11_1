<?php
    session_start();

    require_once __DIR__ . '/../config/connection.php';

    $error = "";
    if (isset($_SESSION['user_id'])) {
        header("Location: ../dashboard.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        try {

            $conn = getDatabase();

            // Find user by email
            $query = "SELECT
                        user_id,
                        user_name,
                        email,
                        password_hash,
                        STATUS,
                        ROLE
                      FROM users
                      WHERE email = ?
                      LIMIT 1";

            $stmt = mysqli_prepare($conn, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $email
            );

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            $user = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            // Verify email and password
            if (
                $user &&
                password_verify(
                    $password,
                    $user['password_hash']
                )
            ) {

                // Check account status
                if (strtolower($user['STATUS']) !== 'active') {

                    $error = "Your account is inactive.";

                } else {

                    // Prevent session fixation
                    session_regenerate_id(true);

                    // Save user information
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_name'] = $user['user_name'];
                    $_SESSION['role'] = $user['ROLE'];

                    // Redirect to dashboard
                    header("Location: ../dashboard.php");
                    exit;
                }

            } else {

                $error = "Invalid email or password.";

            }

        } catch (mysqli_sql_exception $e) {

            error_log($e->getMessage());
            $error = "Login failed. Please try again.";

        }
    }



    
    include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-center align-items-center min-vh-100">
    <form method="post" class="card p-5 w-50 shadow-lg">
        <h2 class="text-center fw-bold">Login Form</h2>
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <div class="d-flex justify-content-between gap-2">
            <button type="submit" class="btn btn-primary w-50">Login</button>
            <a href="../index.php" class="btn btn-secondary w-50">Cancel</a>
        </div>
    </form>
</div>