
<?php

function e($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function redirect($path) {
    header("Location: " . $path);
    exit();
}

function isAdmin() {
    return isset($_SESSION['role'])
        && $_SESSION['role'] === 'admin';
}
