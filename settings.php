<?php
session_start();
include 'db_connect.php';
include "auth.php";
check_access(['admin','staff']);
include_sidebar(); // Make sure your sidebar file is included here

// Only admin or staff
if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: dashboard.php");
    exit();
}

$username = $_SESSION['username'];
$result = $conn->query("SELECT * FROM users WHERE username='$username'");
$user = $result->fetch_assoc();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_email = $_POST['email'];
    $new_password = $_POST['password'];
    $new_notifications = isset($_POST['notifications']) ? 1 : 0;

    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET email='$new_email', password='$hashed', notifications_enabled='$new_notifications' WHERE username='$username'");
        $message = " Settings updated successfully (password changed)!";
    } else {
        $conn->query("UPDATE users SET email='$new_email', notifications_enabled='$new_notifications' WHERE username='$username'");
        $message = " Settings updated successfully!";
    }

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    $user = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Body & Background */
body {
    font-family: 'Poppins', sans-serif;
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
}
body::before {
    content:"";
    position:fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.55); z-index:-1; backdrop-filter: blur(3px);
}

/* Fixed Sidebar Adjustment */
.main-content {
    margin-left: 250px; /* match your sidebar width */
    padding: 40px;
    transition: margin-left 0.3s ease;
}

/* Glassy container */
.container-glass {
    background: rgba(20,20,20,0.55);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 0 25px rgba(0,0,0,0.3);
    max-width: 500px;
    margin: 0 auto;
}

/* Inputs */
.form-control {
    background-color: rgba(255,255,255,0.1);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.2);
}
.form-control::placeholder {
    color: #fff; /* white placeholder text */
}
.form-control:focus {
    background-color: rgba(255,255,255,0.2);
    color: #000;
    border-color: rgba(21,154,130,1); /* teal RGBA */
    box-shadow: 0 0 5px rgba(21,154,130,0.5);
}
.form-control:disabled {
    background: rgba(255,255,255,0.1);
    color: #bbb;
}

/* Checkbox labels */
.form-check-label {
    color: #fff;
}

/* Buttons */
.btn-primary {
    background-color: #1ABC9C;
    border: none;
}
.btn-primary:hover {
    background-color: rgba(21,154,130,1);
}

/* Info box */
.alert-info-login {
    background: rgba(0,0,0,0.3);
    color: #fff;
    border-radius: 5px;
    padding: 5px 10px;
}

/* Responsive for mobile */
@media(max-width:992px){
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
}
</style>
</head>
<body>

<div class="main-content">
    <div class="container-glass">
        <h3 class="text-center mb-4">Account Settings</h3>

        <?php if ($message): ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']); ?>" disabled>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label>New Password (optional)</label>
                <input type="password" name="password" class="form-control" placeholder="Enter new password">
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="notifications" id="notifications" <?= $user['notifications_enabled'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="notifications">Enable System Notifications</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Save Changes</button>
        </form>
    </div>
</div>

</body>
</html>
