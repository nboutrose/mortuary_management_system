<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Allowed roles passed as an array
function check_access(array $allowed_roles) {
    if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: unauthorized.php");
        exit();
    }
}

// Include correct sidebar based on role
function include_sidebar() {
    if ($_SESSION['role'] === 'admin') {
        include 'sidebar_admin.php';
    } elseif ($_SESSION['role'] === 'staff') {
        include 'sidebar_staff.php';
    } elseif ($_SESSION['role'] === 'user') {
        include 'sidebar_user.php';
    }
}
?>
