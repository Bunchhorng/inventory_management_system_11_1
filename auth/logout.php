
<?php
// ======================================
// STOCKFLOW - LOGOUT
// ======================================

// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: /inventory_management/auth/login.php");
exit;
?>
