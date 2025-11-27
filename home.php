<?php
session_start();
include "auth.php"; 
include "sidebar_user.php";

// only logged in users allowed
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Ensure the username is available for personalization
$username = $_SESSION['username'] ?? 'User';
$is_logged_in = true; // User is definitively logged in
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | Mortuary Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a2e0b5e3ad.js" crossorigin="anonymous"></script>
<style>
/* --- General Styling (No change) --- */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #ECF0F1;
    background: url('images/index.jpg') no-repeat center center fixed; 
    background-size: cover;
    position: relative;
    min-height: 100vh;
}

/* Dark overlay for readability (No change) */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    z-index: -1;
    backdrop-filter: blur(3px);
}

/* Navbar Style */
.navbar {
    background-color: rgba(0,0,0,0.7);
    backdrop-filter: blur(5px);
    border-bottom: 1px solid rgba(255,255,255,0.1);
    
    /* 🛑 FIX 1: Push Navbar right and limit width 🛑 */
    margin-left: 250px; /* Match sidebar width */
    width: calc(100% - 250px);
    transition: margin-left 0.3s;
}
.navbar-brand {
    color: #1ABC9C !important; 
    font-weight: 700;
    font-size: 1.5rem;
}

/* 🛑 FIX 2: Push Main Content right 🛑 */
.main-content {
    margin-left: 250px; /* Match sidebar width */
    padding: 100px 30px 30px; 
    transition: margin-left 0.3s;
}

/* Hero Section (Titles) */
.hero {
    text-align: center;
    padding: 80px 20px 40px;
}
.hero h1 {
    font-size: 2.8rem;
    font-weight: 700;
    color: #ECF0F1; 
    margin-bottom: 10px;
}
.hero p {
    font-size: 1.2rem;
    color: #BDC3C7; 
    margin-bottom: 30px;
}


.access-card {
    background: rgba(0, 0, 0, 0.7); 
    border-radius: 12px;
    padding: 20px 30px;
    display: inline-block;
    box-shadow: 0 0 15px rgba(26, 188, 156, 0.3); 
    border: 1px solid rgba(26, 188, 156, 0.5);
    margin-top: 20px;
}
.access-card p {
    margin: 0 !important;
    font-size: 1.2rem;
    color: #fff;
    font-weight: 600;
}

/* --- Features Section (No change) --- */
.features {
    padding: 60px 15px;
    text-align: center;
}
.feature-card {
    background: transparent; 
    border-radius: 0; 
    color: #ECF0F1; 
    padding: 0 5px; 
    margin-bottom: 20px;
    transition: all 0.3s ease; 
    box-shadow: none; 
    border: none;
}
.feature-card h4 {
    font-size: 1.3rem; 
    margin-bottom: 8px; 
    color: #1ABC9C; /* Teal Heading */
}
.feature-card p {
    font-size: 0.95rem; 
    color: #ECF0F1; 
}
.feature-card i {
    color: #1ABC9C; /* Teal Icon */
    margin-bottom: 10px; 
}


/* --- Footer --- */
footer {
    text-align: center;
    padding: 30px 0;
    color: #aaa;
    background-color: rgba(0,0,0,0.6);
    border-top: 1px solid rgba(255,255,255,0.1);
    /* 🛑 FIX 3: Push Footer right and control width 🛑 */
    margin-left: 250px;
    width: calc(100% - 250px);
}
footer a {
    color: #1ABC9C;
    text-decoration: none;
}
footer a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="home.php"><i class="fas fa-cross"></i> MMS USER</a>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0"></ul>
            
            <div class="d-flex">
                <span class="navbar-text me-3 text-light">
                    <i class="fas fa-user-circle"></i> Welcome <?php echo htmlspecialchars($username); ?>
                </span>
                <a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="main-content">
    <section class="hero">
        <h1>Welcome to Your Dashboard</h1>
        <p>Mortuary Management System Overview</p>
    </section>

    <section class="features container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i class="fas fa-folder-open fa-3x mb-3"></i> 
                    <h4>Transparent Digital Records</h4>
                    <p>Organize and track all records securely with ease and transparency.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i class="fas fa-location-arrow fa-3x mb-3"></i>
                    <h4>Real-Time Location Tracking</h4>
                    <p>Monitor and locate stored remains accurately in real-time.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i class="fas fa-shield-alt fa-3x mb-3"></i>
                    <h4>HIPAA-Compliant Security</h4>
                    <p>Only authorized staff and admins can access or modify sensitive data.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<footer>
    <p>&copy; 2025 Mortuary Management System | Proudly developed by Nellyvallentine Damary</p>
    <p> <a href="contact_support.php">Contact Support</a></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>