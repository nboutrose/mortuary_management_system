<?php
session_start();
include 'auth.php';
check_access(['admin', 'staff', 'user']);
include_sidebar();
session_unset();
session_destroy();
header("Location: login.php");
exit();
?>