<?php
// THIS PAGE IS PUBLICLY ACCESSIBLE. 
// We only start the session inside the POST block to check login status
$message_status = "";
$name = $email = $subject = $message = '';
$redirect_url = "index.php"; // Default redirection for non-logged-in users

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Manually start session here to check if the user is logged in
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check if the user is logged in and set the redirection URL accordingly
    if (isset($_SESSION['role'])) {
        $redirect_url = "home.php"; // Redirect to the user dashboard
    } else {
        $redirect_url = "index.php"; // Redirect to the public landing page
    }

    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    
    // --- BASIC SERVER-SIDE VALIDATION ---
    if (empty($name) || !$email || empty($subject) || empty($message)) {
        $message_status = "<div class='alert alert-danger'>⚠ All fields are required and email must be valid.</div>";
    } else {
        // --- Successful Submission Placeholder ---
        // In a live system, you would execute the email sending script here.
        
        // Use JavaScript to redirect after a successful message display
        echo "
            <script>
                alert('Thank you! Your message has been sent successfully.');
                window.location.href = '{$redirect_url}';
            </script>
        ";
        exit; // Terminate script after sending the redirect header
    }
} else {
    // If accessing the page directly (GET request), check session to set back button URL
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['role'])) {
        $redirect_url = "home.php";
    } else {
        $redirect_url = "index.php";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Support | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* --- Styling (Same as before) --- */
body {
    background: url('images/your_chosen_background_image.jpg') no-repeat center center fixed; 
    background-size: cover;
    font-family: 'Poppins', sans-serif;
    color: #ECF0F1;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);
    z-index: -1;
    backdrop-filter: blur(4px);
}

.contact-container {
    padding: 80px 15px;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-grow: 1;
}

.contact-card {
    background: rgba(20, 20, 20, 0.9);
    border-radius: 12px;
    padding: 35px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 0 25px rgba(26, 188, 156, 0.2);
    border: 1px solid rgba(26, 188, 156, 0.3);
}

.contact-card h2 {
    color: #1ABC9C;
    text-align: center;
    margin-bottom: 25px;
    font-weight: 700;
}

.form-control {
    background-color: #2c2c2c;
    color: #ECF0F1;
    border: 1px solid #1ABC9C;
    resize: none;
}

.form-control:focus {
    background-color: #1a1a1a;
    border-color: #1ABC9C;
    box-shadow: 0 0 5px rgba(26, 188, 156, 0.5);
}

.btn-primary {
    background-color: #1ABC9C;
    border: none;
    transition: all 0.3s;
}

.btn-primary:hover {
    background-color: #16a085;
}

.alert-success {
    background-color: rgba(26, 188, 156, 0.2);
    border-color: #1ABC9C;
    color: #1ABC9C;
}

.alert-danger {
    background-color: rgba(192, 57, 43, 0.2);
    border-color: #C0392B;
    color: #C0392B;
}

footer {
    text-align: center;
    padding: 20px 0;
    color: #aaa;
    background-color: rgba(0,0,0,0.8);
    border-top: 1px solid rgba(255,255,255,0.1);
    margin-top: auto;
}
footer a {
    color: #1ABC9C;
    text-decoration: none;
}
</style>
</head>
<body>

<div class="contact-container">
    <div class="contact-card">
        <h2><i class="fas fa-headset"></i> Contact Support</h2>

        <?php echo $message_status; ?>

        <form method="post" action="contact.php">
            
            <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" class="form-control" id="name" name="name" required value="<?php echo htmlspecialchars($name); ?>">
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">
            </div>

            <div class="mb-3">
                <label for="subject" class="form-label">Subject</label>
                <input type="text" class="form-control" id="subject" name="subject" required value="<?php echo htmlspecialchars($subject); ?>">
            </div>
            
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($message); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mt-3">Send Message</button>
        </form>
        
        <p class="text-center mt-4">
            <a href="<?php echo htmlspecialchars($redirect_url); ?>" style="color: #1ABC9C;">← Back to Home / Dashboard</a>
        </p>
    </div>
</div>

<footer>
    <p>&copy; 2025 Mortuary Management System | Proudly developed by Nellyvallentine Damary</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>