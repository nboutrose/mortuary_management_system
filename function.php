<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_access($roles = []) {
    if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], $roles)) {
        header("Location: dashboard.php");
        exit();
    }
}

function include_sidebar() {
    if ($_SESSION['role'] === 'admin') {
        include 'sidebar_admin.php';
    } elseif ($_SESSION['role'] === 'staff') {
        include 'sidebar_staff.php';
    }
}
