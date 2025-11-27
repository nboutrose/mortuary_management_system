<?php
session_start();
include "auth.php";
include "sidebar_user.php";

// Restrict access to logged-in users only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | Mortuary Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: url('images/index.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #ECF0F1;
    margin: 0;
    min-height: 100vh;
    position: relative;
}

/* Dark overlay */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    z-index: -1;
    backdrop-filter: blur(3px);
}

/* Main content */
.main-content {
    margin-left: 250px; /* Sidebar width */
    padding: 40px 60px;
}

.container-glass {
    backdrop-filter: blur(15px);
    background: rgba(20,20,20,0.55);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 0 25px rgba(0,0,0,0.3);
}

h2 {
    color: #A9DFBF;
    margin-bottom: 20px;
}

p {
    line-height: 1.7;
    color: #D6DBDF;
}

footer {
    text-align: center;
    padding: 20px;
    background: rgba(0,0,0,0.6);
    color: #aaa;
    margin-top: 40px;
    border-top: 1px solid rgba(255,255,255,0.1);
}

@media (max-width: 992px) {
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
}
</style>
</head>
<body>

<!-- Sidebar is included via sidebar_user.php -->

<div class="main-content">
    <div class="container-glass">
        <h2>About Our Mortuary Management System</h2>
        <p class="mt-3">
            Our Mortuary Management System was developed to simplify record-keeping and communication between
            staff and clients. It allows users to track deceased records, view details, and stay informed
            about the status of their loved ones.
        </p>
        <p>
            The system improves transparency, efficiency, and reduces manual paperwork in mortuary operations.
        </p>
    </div>
</div>

<footer>
    <p>&copy; 2025 Mortuary Management System | Proudly designed by Nelly Damary</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
