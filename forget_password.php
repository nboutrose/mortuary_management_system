<?php
session_start();
include 'db_connect.php'; // Database connection

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_or_email = trim($_POST['identifier']);

    if (empty($username_or_email)) {
        $message = "⚠ Please enter your username or email.";
    } else {
        $stmt = $conn->prepare("SELECT id, email FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username_or_email, $username_or_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $user_id = $user['id'];
            $user_email = $user['email'];

            $token = bin2hex(random_bytes(32)); 
            $expiry = date("Y-m-d H:i:s", time() + 3600); 

            $conn->query("DELETE FROM password_resets WHERE user_id = '$user_id'");

            $stmt_insert = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("iss", $user_id, $token, $expiry);
            $stmt_insert->execute();
            $stmt_insert->close();

            $reset_link = "http://localhost/your_project_folder/reset_password.php?token=" . $token;

            // Email sending logic here
            // mail($user_email, "Password Reset Request", $reset_link);

            $message = "If an account with that username or email exists, a password reset link has been sent.";
        } else {
            $message = "If an account with that username or email exists, a password reset link has been sent.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    z-index: -1;
    backdrop-filter: blur(3px);
}

.card {
    background: rgba(0,0,0,0.85);
    border-radius: 12px;
    width: 380px;
    padding: 30px;
    border: 1px solid rgba(26,188,156,0.6);
    box-shadow: 0 0 20px rgba(26,188,156,0.3);
}

.card h3 {
    text-align: center;
    margin-bottom: 25px;
    color: #1ABC9C;
}

.form-control {
    background-color: #111;
    color: #fff;
    border: 1px solid #1ABC9C;
}

.form-control::placeholder {
    color: #B2BABB; /* visible placeholder */
    opacity: 1;
}

.form-control:focus {
    background-color: #111;
    border-color: #17a589;
    box-shadow: 0 0 5px rgba(26,188,156,0.4);
    color: #fff;
}

.btn-primary {
    background-color: #1ABC9C;
    border: none;
    color: #fff;
}

.btn-primary:hover {
    background-color: #17a589;
}

.alert {
    background-color: rgba(26,188,156,0.3);
    border: none;
    color: #ECF0F1;
    text-align: center;
}

a {
    color: #1ABC9C;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

.text-muted {
    color: #B2BABB !important;
}
</style>
</head>
<body>

<div class="card shadow">
    <h3>Password Recovery</h3>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="post">
        <p class="text-center text-muted">Enter your username or email address below.</p>
        <div class="mb-3">
            <label>Username or Email</label>
            <input type="text" name="identifier" class="form-control" required placeholder="Enter username or email">
        </div>

        <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>

        <p class="text-center mt-3">
            <a href="login.php">⬅ Back to Login</a>
        </p>
    </form>
</div>

</body>
</html>
