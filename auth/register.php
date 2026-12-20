<?php
session_start();

require_once __DIR__ . '/../config/connection.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($name) > 100 ||
        strlen($email) > 150 ||
        strlen($password) < 8
    ) {
        $error = "Please enter valid registration details. Password must be at least 8 characters.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $conn = getDatabase();
            $query = "INSERT INTO users
                      (user_name, email, password_hash, STATUS, ROLE)
                      VALUES (?, ?, ?, 'active', 'staff')";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashedPassword);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            header("Location: login.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $error = "Email already exists!";
            } else {
                error_log($e->getMessage());
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>


<style>
/* ==========================================
   STOCKFLOW - REGISTER PAGE
========================================== */

.sf-register-page {
    min-height: 100vh;
    background: #f3f6fb;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 35px 20px;
    font-family: system-ui, -apple-system,
                 "Segoe UI", sans-serif;
}

/* Main Layout */

.sf-register-container {
    width: 100%;
    max-width: 1150px;
    min-height: 650px;
    display: grid;
    grid-template-columns: 48% 52%;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(15, 23, 42, 0.07);
}

/* ==========================================
   LEFT SIDE
========================================== */

.sf-register-left {
    background: #10223c;
    color: #ffffff;
    padding: 55px 48px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* Branding */

.sf-register-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 23px;
    font-weight: 750;
    letter-spacing: -0.7px;
}

.sf-register-brand-icon {
    width: 43px;
    height: 43px;
    background: #2563eb;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

/* Description */

.sf-register-content {
    margin: 65px 0 40px;
}

.sf-register-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #93c5fd;
    background: rgba(59, 130, 246, 0.12);
    border: 1px solid rgba(147, 197, 253, 0.15);
    border-radius: 30px;
    padding: 8px 14px;
    font-size: 12px;
    font-weight: 650;
    margin-bottom: 25px;
}

.sf-register-content h1 {
    font-size: clamp(30px, 3.2vw, 43px);
    font-weight: 780;
    letter-spacing: -1.5px;
    line-height: 1.2;
    margin-bottom: 22px;
}

.sf-register-content h1 span {
    color: #60a5fa;
}

.sf-register-description {
    font-size: 15px;
    color: #b9c8dc;
    line-height: 1.85;
    max-width: 400px;
    margin-bottom: 30px;
}

/* Feature List */

.sf-register-features {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.sf-register-feature {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.sf-register-feature-icon {
    width: 35px;
    height: 35px;
    min-width: 35px;
    background: rgba(59, 130, 246, 0.14);
    border-radius: 9px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #93c5fd;
    font-size: 16px;
}

.sf-register-feature h3 {
    font-size: 14px;
    font-weight: 650;
    margin: 0 0 4px;
    color: #ffffff;
}

.sf-register-feature p {
    font-size: 12px;
    color: #9fb0c9;
    margin: 0;
    line-height: 1.6;
}

/* Sample Stock Preview */

.sf-register-preview {
    margin-top: 35px;
    background: rgba(255, 255, 255, 0.055);
    border: 1px solid rgba(255, 255, 255, 0.10);
    border-radius: 12px;
    padding: 20px;
}

.sf-register-preview-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}

.sf-register-preview-title {
    font-size: 13px;
    font-weight: 650;
}

.sf-register-preview-badge {
    color: #86efac;
    font-size: 11px;
    font-weight: 600;
}

.sf-register-progress {
    display: flex;
    width: 100%;
    height: 8px;
    border-radius: 20px;
    overflow: hidden;
    background: #334155;
    margin-bottom: 13px;
}

.sf-register-progress .healthy {
    width: 80%;
    background: #4ade80;
}

.sf-register-progress .low {
    width: 15%;
    background: #fbbf24;
}

.sf-register-progress .empty {
    width: 5%;
    background: #f87171;
}

.sf-register-preview-text {
    font-size: 11px;
    color: #9fb0c9;
    margin: 0;
}

.sf-register-left-footer {
    font-size: 12px;
    color: #8295b0;
    margin-top: 30px;
}

/* ==========================================
   RIGHT SIDE
========================================== */

.sf-register-right {
    padding: 55px 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
}

.sf-register-form-wrapper {
    width: 100%;
    max-width: 430px;
}

.sf-register-form-tag {
    color: #2563eb;
    font-size: 12px;
    font-weight: 750;
    letter-spacing: 1.2px;
    margin-bottom: 12px;
}

.sf-register-title {
    font-size: 30px;
    font-weight: 780;
    letter-spacing: -1px;
    color: #0f172a;
    margin-bottom: 10px;
}

.sf-register-subtitle {
    font-size: 14px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 32px;
}

/* Form Fields */

.sf-register-right .form-label {
    font-size: 13px;
    font-weight: 650;
    color: #334155;
    margin-bottom: 9px;
}

.sf-register-right .form-control {
    width: 100%;
    height: 49px;
    border: 1px solid #dce3ed;
    border-radius: 9px;
    background: #ffffff;
    color: #0f172a;
    font-size: 14px;
    padding: 12px 15px;
    transition: border-color .2s, box-shadow .2s;
}

.sf-register-right .form-control::placeholder {
    color: #94a3b8;
}

.sf-register-right .form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    outline: none;
}

/* Input With Icon */

.sf-register-input {
    position: relative;
}

.sf-register-input > i {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    font-size: 16px;
    color: #94a3b8;
    pointer-events: none;
}

.sf-register-input .form-control {
    padding-left: 43px;
}

.sf-register-input:focus-within > i {
    color: #2563eb;
}

.sf-register-field {
    margin-bottom: 22px;
}

.sf-register-hint {
    margin-top: 8px;
    font-size: 12px;
    color: #94a3b8;
}

/* Submit Button */

.sf-register-submit {
    width: 100%;
    height: 49px;
    background: #2563eb;
    border: 1px solid #2563eb;
    border-radius: 9px;
    color: #ffffff;
    font-size: 14px;
    font-weight: 650;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    transition: background .2s;
    cursor: pointer;
}

.sf-register-submit:hover {
    background: #1d4ed8;
    color: #ffffff;
}

/* Login Link */

.sf-register-login {
    text-align: center;
    margin-top: 25px;
    font-size: 13px;
    color: #64748b;
}

.sf-register-login a {
    color: #2563eb;
    text-decoration: none;
    font-weight: 700;
}

.sf-register-login a:hover {
    text-decoration: underline;
}

/* Divider */

.sf-register-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 28px 0 22px;
}

/* Back Home */

.sf-register-back {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 13px;
    text-decoration: none;
}

.sf-register-back:hover {
    color: #2563eb;
}

/* ==========================================
   RESPONSIVE DESIGN
========================================== */

@media (max-width: 991.98px) {

    .sf-register-container {
        grid-template-columns: 43% 57%;
    }

    .sf-register-left {
        padding: 42px 30px;
    }

    .sf-register-right {
        padding: 45px 35px;
    }

    .sf-register-content h1 {
        font-size: 32px;
    }
}

@media (max-width: 767.98px) {

    .sf-register-page {
        padding: 20px 12px;
        align-items: flex-start;
    }

    .sf-register-container {
        max-width: 520px;
        grid-template-columns: 1fr;
        min-height: auto;
        border-radius: 16px;
    }

    .sf-register-left {
        padding: 32px 28px;
    }

    .sf-register-content {
        margin: 35px 0 0;
    }

    .sf-register-content h1 {
        font-size: 29px;
        margin-bottom: 13px;
    }

    .sf-register-description {
        font-size: 13px;
        margin-bottom: 0;
    }

    .sf-register-features,
    .sf-register-preview,
    .sf-register-left-footer {
        display: none;
    }

    .sf-register-right {
        padding: 40px 28px;
    }

    .sf-register-title {
        font-size: 26px;
    }
}

@media (max-width: 400px) {

    .sf-register-brand {
        font-size: 20px;
    }

    .sf-register-left {
        padding: 28px 22px;
    }

    .sf-register-right {
        padding: 32px 22px;
    }
}
</style>


<!-- ==========================================
     STOCKFLOW REGISTER PAGE
========================================== -->

<div class="sf-register-page">

    <div class="sf-register-container">

        <!-- =====================================
             LEFT SIDE - DESCRIPTION
        ====================================== -->

        <div class="sf-register-left">

            <div>

                <!-- Brand -->
                <div class="sf-register-brand">

                    <div class="sf-register-brand-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <span>StockFlow</span>

                </div>


                <!-- Main Content -->
                <div class="sf-register-content">

                    <div class="sf-register-tag">
                        <i class="bi bi-stars"></i>
                        SMART INVENTORY MANAGEMENT
                    </div>

                    <h1>
                        Manage your
                        inventory with
                        <span>confidence.</span>
                    </h1>

                    <p class="sf-register-description">
                        Make inventory management easier
                        with StockFlow. Organize your products,
                        monitor stock levels, and manage
                        everything from one simple workspace.
                    </p>


                    <!-- Features -->
                    <div class="sf-register-features">

                        <!-- Product Management -->
                        <div class="sf-register-feature">

                            <div class="sf-register-feature-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>

                            <div>
                                <h3>Product Management</h3>

                                <p>
                                    Organize all your products
                                    in one place.
                                </p>
                            </div>

                        </div>


                        <!-- Stock Monitoring -->
                        <div class="sf-register-feature">

                            <div class="sf-register-feature-icon">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>

                            <div>
                                <h3>Stock Monitoring</h3>

                                <p>
                                    Track inventory levels
                                    and identify low stock.
                                </p>
                            </div>

                        </div>


                        <!-- Categories -->
                        <div class="sf-register-feature">

                            <div class="sf-register-feature-icon">
                                <i class="bi bi-folder2-open"></i>
                            </div>

                            <div>
                                <h3>Organized Categories</h3>

                                <p>
                                    Keep products grouped
                                    and easy to find.
                                </p>
                            </div>

                        </div>

                    </div>


                    <!-- Stock Preview -->
                    <div class="sf-register-preview">

                        <div class="sf-register-preview-head">

                            <span class="sf-register-preview-title">
                                Inventory Health
                            </span>

                            <span class="sf-register-preview-badge">
                                <i class="bi bi-circle-fill me-1"></i>
                                80% Healthy
                            </span>

                        </div>

                        <div class="sf-register-progress"
                             role="img"
                             aria-label="Sample stock health: 80 percent healthy, 15 percent low stock, 5 percent out of stock">

                            <span class="healthy"></span>
                            <span class="low"></span>
                            <span class="empty"></span>

                        </div>

                        <p class="sf-register-preview-text">
                            Sample inventory overview for illustration
                        </p>

                    </div>

                </div>

            </div>


            <!-- Footer -->
            <div class="sf-register-left-footer">
                &copy; <?php echo date('Y'); ?> StockFlow.
                Inventory Management System.
            </div>

        </div>


        <!-- =====================================
             RIGHT SIDE - REGISTER FORM
        ====================================== -->

        <div class="sf-register-right">

            <div class="sf-register-form-wrapper">

                <!-- Form Heading -->
                <div class="sf-register-form-tag">
                    GET STARTED
                </div>

                <h2 class="sf-register-title">
                    Create an account
                </h2>

                <p class="sf-register-subtitle">
                    Enter your details below to create
                    your StockFlow account.
                </p>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Register Form -->
                <form method="post">

                    <!-- Username -->
                    <div class="sf-register-field">

                        <label for="username"
                               class="form-label">
                            Username
                        </label>

                        <div class="sf-register-input">

                            <i class="bi bi-person"></i>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Enter your username"
                                autocomplete="username"
                                required
                            >

                        </div>

                    </div>


                    <!-- Email Address -->
                    <div class="sf-register-field">

                        <label for="email"
                               class="form-label">
                            Email Address
                        </label>

                        <div class="sf-register-input">

                            <i class="bi bi-envelope"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                placeholder="you@example.com"
                                autocomplete="email"
                                required
                            >

                        </div>

                    </div>


                    <!-- Password -->
                    <div class="sf-register-field">

                        <label for="password"
                               class="form-label">
                            Password
                        </label>

                        <div class="sf-register-input">

                            <i class="bi bi-lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Create a password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                        </div>

                        <p class="sf-register-hint">
                            Password must be at least
                            8 characters long.
                        </p>

                    </div>


                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="sf-register-submit"
                    >

                        Create Account

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>


                <!-- Login Link -->
                <div class="sf-register-login">

                    Already have an account?

                    <a href="login.php">
                        Sign In
                    </a>

                </div>


                <!-- Divider -->
                <div class="sf-register-divider"></div>


                <!-- Back to Home -->
                <a href="../index.php"
                   class="sf-register-back">

                    <i class="bi bi-arrow-left"></i>

                    Back to homepage

                </a>

            </div>

        </div>

    </div>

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
        header("Location: /inventory_management/auth/login.php");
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
