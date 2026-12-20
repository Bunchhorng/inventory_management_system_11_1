<?php
    session_start();

    require_once __DIR__ . '/../config/connection.php';

    $error = "";
    $success = "";
    $email_value = "";

    if (isset($_SESSION['user_id']) && empty($_GET['logged_in'])) {
        header("Location: ../dashboard.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $email_value = $email;

        try {
            $conn = getDatabase();

            // Find user by email
            $query = "SELECT
                        user_id,
                        user_name,
                        email,
                        password_hash,
                        status,
                        role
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
                if (strtolower($user['status']) !== 'active') {
                    $error = "Your account is inactive. Please contact an administrator.";
                } else {
                    // Prevent session fixation
                    session_regenerate_id(true);

                    // Save user information
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_name'] = $user['user_name'];
                    $_SESSION['role'] = $user['role'];

                    // Show success notification, then redirect via JS
                    $success = "Welcome back, " . htmlspecialchars($user['user_name']) . "! Redirecting to your dashboard...";
                }
            } else {
                $error = "Invalid email or password. Please try again.";
            }

        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = "Login failed. Please try again.";
        }
    }

    include __DIR__ . '/../includes/header.php';
?>


<style>
/* ==========================================
   STOCKFLOW - LOGIN PAGE
========================================== */

.sf-login-page {
    min-height: 100vh;
    background: #f3f6fb;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 35px 20px;
    font-family: system-ui, -apple-system,
                 "Segoe UI", sans-serif;
}

/* Main Container */

.sf-login-container {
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
   LEFT SIDE - INFORMATION
========================================== */

.sf-login-left {
    background: #10223c;
    color: #ffffff;
    padding: 55px 48px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.sf-login-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 23px;
    font-weight: 750;
    letter-spacing: -0.7px;
}

.sf-login-brand-icon {
    width: 43px;
    height: 43px;
    background: #2563eb;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.sf-login-content {
    margin: 60px 0 35px;
}

.sf-login-tag {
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

.sf-login-content h1 {
    font-size: clamp(30px, 3.2vw, 43px);
    font-weight: 780;
    letter-spacing: -1.5px;
    line-height: 1.2;
    margin-bottom: 22px;
}

.sf-login-content h1 span {
    color: #60a5fa;
}

.sf-login-description {
    font-size: 15px;
    color: #b9c8dc;
    line-height: 1.85;
    max-width: 400px;
    margin-bottom: 30px;
}

.sf-login-features {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.sf-login-feature {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.sf-login-feature-icon {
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

.sf-login-feature h3 {
    font-size: 14px;
    font-weight: 650;
    margin: 0 0 4px;
    color: #ffffff;
}

.sf-login-feature p {
    font-size: 12px;
    color: #9fb0c9;
    margin: 0;
    line-height: 1.6;
}

.sf-login-preview {
    margin-top: 35px;
    background: rgba(255, 255, 255, 0.055);
    border: 1px solid rgba(255, 255, 255, 0.10);
    border-radius: 12px;
    padding: 20px;
}

.sf-login-preview-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}

.sf-login-preview-title {
    font-size: 13px;
    font-weight: 650;
}

.sf-login-preview-badge {
    color: #86efac;
    font-size: 11px;
    font-weight: 600;
}

.sf-login-progress {
    display: flex;
    width: 100%;
    height: 8px;
    border-radius: 20px;
    overflow: hidden;
    background: #334155;
    margin-bottom: 13px;
}

.sf-login-progress .healthy {
    width: 80%;
    background: #4ade80;
}

.sf-login-progress .low {
    width: 15%;
    background: #fbbf24;
}

.sf-login-progress .empty {
    width: 5%;
    background: #f87171;
}

.sf-login-preview-text {
    font-size: 11px;
    color: #9fb0c9;
    margin: 0;
}

.sf-login-left-footer {
    font-size: 12px;
    color: #8295b0;
    margin-top: 30px;
}

/* ==========================================
   RIGHT SIDE - LOGIN FORM
========================================== */

.sf-login-right {
    padding: 55px 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
}

.sf-login-form-wrapper {
    width: 100%;
    max-width: 430px;
}

.sf-login-form-tag {
    color: #2563eb;
    font-size: 12px;
    font-weight: 750;
    letter-spacing: 1.2px;
    margin-bottom: 12px;
}

.sf-login-title {
    font-size: 30px;
    font-weight: 780;
    letter-spacing: -1px;
    color: #0f172a;
    margin-bottom: 10px;
}

.sf-login-subtitle {
    font-size: 14px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 26px;
}

/* Notifications (Error & Success) */

.sf-login-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 10px;
    font-size: 13.5px;
    line-height: 1.5;
    margin-bottom: 22px;
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.sf-login-alert i {
    font-size: 16px;
    margin-top: 1px;
    flex-shrink: 0;
}

.sf-login-alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
}

.sf-login-alert-success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #15803d;
}

/* Form Fields */

.sf-login-right .form-label {
    font-size: 13px;
    font-weight: 650;
    color: #334155;
    margin-bottom: 9px;
}

.sf-login-right .form-control {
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

.sf-login-right .form-control::placeholder {
    color: #94a3b8;
}

.sf-login-right .form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    outline: none;
}

.sf-login-input {
    position: relative;
}

.sf-login-input > i {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    font-size: 16px;
    color: #94a3b8;
    pointer-events: none;
}

.sf-login-input .form-control {
    padding-left: 43px;
}

.sf-login-input:focus-within > i {
    color: #2563eb;
}

.sf-login-field {
    margin-bottom: 23px;
}

.sf-login-password .form-control {
    padding-right: 48px;
}

.sf-login-toggle {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    border-radius: 6px;
}

.sf-login-toggle:hover {
    color: #2563eb;
    background: #eff6ff;
}

.sf-login-submit {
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

.sf-login-submit:hover {
    background: #1d4ed8;
    color: #ffffff;
}

.sf-login-submit:disabled {
    opacity: 0.75;
    cursor: not-allowed;
}

.sf-login-register {
    text-align: center;
    margin-top: 25px;
    font-size: 13px;
    color: #64748b;
}

.sf-login-register a {
    color: #2563eb;
    text-decoration: none;
    font-weight: 700;
}

.sf-login-register a:hover {
    text-decoration: underline;
}

.sf-login-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 28px 0 22px;
}

.sf-login-back {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 13px;
    text-decoration: none;
}

.sf-login-back:hover {
    color: #2563eb;
}

/* Responsive */

@media (max-width: 991.98px) {
    .sf-login-container {
        grid-template-columns: 43% 57%;
    }
    .sf-login-left {
        padding: 42px 30px;
    }
    .sf-login-right {
        padding: 45px 35px;
    }
    .sf-login-content h1 {
        font-size: 32px;
    }
}

@media (max-width: 767.98px) {
    .sf-login-page {
        padding: 20px 12px;
        align-items: flex-start;
    }
    .sf-login-container {
        max-width: 520px;
        grid-template-columns: 1fr;
        min-height: auto;
        border-radius: 16px;
    }
    .sf-login-left {
        padding: 32px 28px;
    }
    .sf-login-content {
        margin: 35px 0 0;
    }
    .sf-login-content h1 {
        font-size: 29px;
        margin-bottom: 13px;
    }
    .sf-login-description {
        font-size: 13px;
        margin-bottom: 0;
    }
    .sf-login-features,
    .sf-login-preview,
    .sf-login-left-footer {
        display: none;
    }
    .sf-login-right {
        padding: 40px 28px;
    }
    .sf-login-title {
        font-size: 26px;
    }
}

@media (max-width: 400px) {
    .sf-login-brand {
        font-size: 20px;
    }
    .sf-login-left {
        padding: 28px 22px;
    }
    .sf-login-right {
        padding: 32px 22px;
    }
}
</style>


<!-- ==========================================
     STOCKFLOW LOGIN PAGE
========================================== -->

<div class="sf-login-page">

    <div class="sf-login-container">

        <!-- LEFT SIDE -->
        <div class="sf-login-left">
            <div>
                <div class="sf-login-brand">
                    <div class="sf-login-brand-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <span>StockFlow</span>
                </div>

                <div class="sf-login-content">
                    <div class="sf-login-tag">
                        <i class="bi bi-stars"></i>
                        SMART INVENTORY MANAGEMENT
                    </div>

                    <h1>
                        Welcome back to
                        <span>StockFlow.</span>
                    </h1>

                    <p class="sf-login-description">
                        Your inventory, all in one place.
                        Sign in to manage products,
                        monitor stock levels, organize
                        categories, and keep your
                        business running smoothly.
                    </p>

                    <div class="sf-login-features">
                        <div class="sf-login-feature">
                            <div class="sf-login-feature-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div>
                                <h3>Product Management</h3>
                                <p>Keep your products organized and easy to manage.</p>
                            </div>
                        </div>

                        <div class="sf-login-feature">
                            <div class="sf-login-feature-icon">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>
                            <div>
                                <h3>Stock Monitoring</h3>
                                <p>Stay informed about stock levels and low-stock items.</p>
                            </div>
                        </div>

                        <div class="sf-login-feature">
                            <div class="sf-login-feature-icon">
                                <i class="bi bi-folder2-open"></i>
                            </div>
                            <div>
                                <h3>Organized Categories</h3>
                                <p>Find and organize products using clear categories.</p>
                            </div>
                        </div>
                    </div>

                    <div class="sf-login-preview">
                        <div class="sf-login-preview-head">
                            <span class="sf-login-preview-title">Inventory Health</span>
                            <span class="sf-login-preview-badge">
                                <i class="bi bi-circle-fill me-1"></i>
                                80% Healthy
                            </span>
                        </div>

                        <div class="sf-login-progress"
                             role="img"
                             aria-label="Sample stock health: 80 percent healthy, 15 percent low stock, 5 percent out of stock">
                            <span class="healthy"></span>
                            <span class="low"></span>
                            <span class="empty"></span>
                        </div>

                        <p class="sf-login-preview-text">
                            Sample inventory overview for illustration
                        </p>
                    </div>
                </div>
            </div>

            <div class="sf-login-left-footer">
                &copy; <?php echo date('Y'); ?> StockFlow.
                Inventory Management System.
            </div>
        </div>


        <!-- RIGHT SIDE - LOGIN FORM -->
        <div class="sf-login-right">
            <div class="sf-login-form-wrapper">

                <div class="sf-login-form-tag">
                    WELCOME BACK
                </div>

                <h2 class="sf-login-title">
                    Sign in to your account
                </h2>

                <p class="sf-login-subtitle">
                    Enter your email and password to
                    access your StockFlow workspace.
                </p>

                <!-- Notification: Login Error -->
                <?php if ($error !== ''): ?>
                    <div id="loginErrorAlert" class="sf-login-alert sf-login-alert-error" role="alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endif; ?>

                <!-- Notification: Login Success -->
                <?php if ($success !== ''): ?>
                    <div id="loginSuccessAlert" class="sf-login-alert sf-login-alert-success" role="status">
                        <i class="bi bi-check-circle-fill"></i>
                        <span><?= $success ?></span>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="post">

                    <!-- Email -->
                    <div class="sf-login-field">
                        <label for="login-email" class="form-label">
                            Email Address
                        </label>
                        <div class="sf-login-input">
                            <i class="bi bi-envelope"></i>
                            <input
                                type="email"
                                id="login-email"
                                name="email"
                                class="form-control"
                                placeholder="you@example.com"
                                autocomplete="email"
                                value="<?= htmlspecialchars($email_value, ENT_QUOTES, 'UTF-8') ?>"
                                required
                                <?= $success !== '' ? 'disabled' : '' ?>
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="sf-login-field">
                        <label for="login-password" class="form-label">
                            Password
                        </label>
                        <div class="sf-login-input sf-login-password">
                            <i class="bi bi-lock"></i>
                            <input
                                type="password"
                                id="login-password"
                                name="password"
                                class="form-control"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                                <?= $success !== '' ? 'disabled' : '' ?>
                            >

                            <button
                                type="button"
                                class="sf-login-toggle"
                                id="togglePassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="sf-login-submit"
                        <?= $success !== '' ? 'disabled' : '' ?>
                    >
                        <?php if ($success !== ''): ?>
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Redirecting...
                        <?php else: ?>
                            Sign In
                            <i class="bi bi-arrow-right"></i>
                        <?php endif; ?>
                    </button>

                </form>

                <!-- Register Link -->
                <div class="sf-login-register">
                    Don't have an account?
                    <a href="register.php">Create an account</a>
                </div>

                <div class="sf-login-divider"></div>

                <!-- Back Home -->
                <a href="../index.php" class="sf-login-back">
                    <i class="bi bi-arrow-left"></i>
                    Back to homepage
                </a>

            </div>
        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // Auto-hide error notification after 8 seconds
    const errorAlert = document.getElementById('loginErrorAlert');
    if (errorAlert) {
        setTimeout(() => {
            errorAlert.style.opacity = '0';
            errorAlert.style.transform = 'translateY(-4px)';
            setTimeout(() => errorAlert.remove(), 300);
        }, 8000);
    }

    // Redirect after showing login success notification
    <?php if ($success !== ''): ?>
        setTimeout(() => {
            window.location.href = '../dashboard.php';
        }, 1500);
    <?php endif; ?>

    // Show / Hide password
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('login-password');

    if (!togglePassword || !passwordInput) {
        return;
    }

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';

        this.setAttribute('aria-pressed', String(isPassword));
        this.setAttribute(
            'aria-label',
            isPassword ? 'Hide password' : 'Show password'
        );

        const icon = this.querySelector('i');
        if (icon) {
            icon.classList.toggle('bi-eye', !isPassword);
            icon.classList.toggle('bi-eye-slash', isPassword);
        }
    });

});
</script>