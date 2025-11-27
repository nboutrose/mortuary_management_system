<?php
session_start();
// Assuming 'auth.php' handles database connection and general setup. 
include "auth.php";

// Check if the user is logged in
$is_logged_in = isset($_SESSION['role']);
$username = $is_logged_in ? $_SESSION['username'] : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mortuary Management System | Home</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* --- General Styling --- */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #ECF0F1;
    background: url('images/index.jpg') no-repeat center center fixed; 
    background-size: cover;
    position: relative;
    min-height: 100vh;
}

/* Dark overlay for readability */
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
}
.navbar-brand {
    color: #1ABC9C !important; 
    font-weight: 700;
    font-size: 1.5rem;
}

/* --- Main Content --- */
.main-content {
    padding: 100px 30px 30px; 
}

/* Hero Section (Titles and Button) */
.hero {
    text-align: center;
    padding: 80px 20px 40px;
}
.hero h1 {
    font-size: 2.8rem;
    font-weight: 700;
    color: #ECF0F1; /* White Title */
    margin-bottom: 10px;
}
.hero p {
    font-size: 1.2rem;
    color: #BDC3C7; /* Gray Subtitle */
    margin-bottom: 30px;
}

/* 🛑 NEW: Minimalist Access Portal Card Style 🛑 */
.access-card {
    background: rgba(0, 0, 0, 0.7); /* Dark background for button container */
    border-radius: 12px;
    padding: 20px 30px;
    display: inline-block;
    box-shadow: 0 0 15px rgba(26, 188, 156, 0.3); /* Subtle teal glow */
    border: 1px solid rgba(26, 188, 156, 0.5);
    margin-top: 20px;
}

/* Teal Button Styling */
.access-card .btn-primary { 
    background-color: #1ABC9C; 
    border: 2px solid #1ABC9C; 
    transition: all 0.3s; 
    color: white; 
    font-size: 1.2rem;
    padding: 10px 30px;
}
.access-card .btn-primary:hover { 
    background-color: transparent; 
    color: #1ABC9C; 
    border-color: #1ABC9C;
}

/* --- Features Section (Minimalist Text Look) --- */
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
        <a class="navbar-brand" href="index.php"><i class="fas fa-cross"></i> MMS</a>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0"></ul>
            
            <div class="d-flex">
                <?php if ($is_logged_in): ?>
                    <span class="navbar-text me-3 text-light">
                        <i class="fas fa-user-circle"></i> Welcome, <?php echo htmlspecialchars($username); ?>
                    </span>
                    <a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="main-content">
    <section class="hero">
        <h1>Mortuary Management System</h1>
        <p>Dignity, Order, and Compassion in Every Record</p>

        <?php if ($is_logged_in): ?>
             <div class="access-card">
                 <p class="mb-0 fs-5 text-light">Welcome Back, **<?php echo htmlspecialchars($username); ?>**!</p>
             </div>
        <?php else: ?>
             <div class="access-card">
                 <a href="login.php" class="btn btn-lg btn-primary"><i class="fas fa-sign-in-alt"></i>Login</a>
             </div>
        <?php endif; ?>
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