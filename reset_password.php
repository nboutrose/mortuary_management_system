<?php
session_start();
include 'db_connect.php'; // Database connection
date_default_timezone_set('Africa/Nairobi');

$message = "";
$valid_token = false;
$user_id = null;
$token_from_url = null;

// Check if token is present in the URL
if (isset($_GET['token'])) {
    $token_from_url = $_GET['token'];

    $stmt = $conn->prepare("SELECT user_id, expiry FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token_from_url);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $reset_record = $result->fetch_assoc();
        $user_id = $reset_record['user_id'];
        $expiry_time = strtotime($reset_record['expiry']);
        $current_time = time();

        if ($current_time < $expiry_time) {
            $valid_token = true;
        } else {
            $message = "❌ Token Expired. Please request a new password reset link.";
            $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
            $delete_stmt->bind_param("s", $token_from_url);
            $delete_stmt->execute();
            $delete_stmt->close();
        }
    } else {
        $message = "❌ Invalid Token. The link is invalid or already used.";
    }
    $stmt->close();
} else {
    $message = "❌ Access Denied. No reset token provided.";
}

// Handle password form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && $valid_token) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($new_password) || empty($confirm_password)) {
        $message = "⚠ Please fill out both password fields.";
    } elseif ($new_password !== $confirm_password) {
        $message = "⚠ Passwords do not match.";
    } elseif (strlen($new_password) < 8) {
        $message = "⚠ Password must be at least 8 characters long.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update_stmt->bind_param("si", $hashed_password, $user_id);

        if ($update_stmt->execute()) {
            $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
            $delete_stmt->bind_param("s", $token_from_url);
            $delete_stmt->execute();
            $delete_stmt->close();

            $message = "✅ Password successfully reset! You can now <a href='login.php'>log in</a>.";
            $valid_token = false;
        } else {
            $message = "Database error during password update: " . $conn->error;
        }
        $update_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #ECF0F1;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Poppins', sans-serif;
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

.card {
    background: rgba(50,50,50,0.85);
    border: 1px solid #1ABC9C;
    border-radius: 12px;
    width: 380px;
    padding: 25px;
    box-shadow: 0 0 15px rgba(26, 188, 156, 0.3);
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

.form-control:focus {
    background-color: #111;
    border-color: #17a589;
    box-shadow: 0 0 5px rgba(26, 188, 156, 0.4);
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
    background-color: rgba(26, 188, 156, 0.3);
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
</style>
</head>
<body>

<div class="card shadow">
    <h3>Set New Password</h3>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($valid_token): ?>
    <form method="post">
        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required minlength="8" placeholder="Enter new password">
        </div>
        
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required minlength="8" placeholder="Confirm new password">
        </div>

        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
    </form>
    <?php else: ?>
        <p class="text-center mt-3">
            <a href="forgot_password.php">Request a New Reset Link</a>
        </p>
    <?php endif; ?>

    <p class="text-center mt-3">
        <a href="login.php">⬅ Back to Login</a>
    </p>
</div>

</body>
</html>
