<?php
session_start();
include('db_connect.php');
include "auth.php";
include "sidebar_admin.php";

// Restrict access to ADMIN only
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);
    $role = trim($_POST['role']);

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Username already exists!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed, $role);

            if ($stmt->execute()) {
                $message = "New $role account created successfully!";
            } else {
                $message = "Error creating account. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register User | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    color:#ECF0F1;
}
body::before {
    content:""; position:fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.55); z-index:-1; backdrop-filter: blur(3px);
}
.main-content { padding:40px; margin-left:250px; } /* keep space for sidebar */
.container-glass {
    backdrop-filter: blur(15px);
    background: rgba(20,20,20,0.55);
    border-radius:20px; padding:30px;
    box-shadow:0 0 25px rgba(0,0,0,0.3);
    max-width: 500px;
    margin: auto;
}
.form-control {
    background: rgba(255,255,255,0.1);
    border:1px solid rgba(255,255,255,0.2);
    color:#fff;
}
.form-control:focus {
    background: rgba(255,255,255,0.25);
    border-color:#9fd3c7;
    color:#000;
}
.btn-primary {
    background: #159a82;
    border:none;
    color:#fff;
    font-weight:600;
}
.btn-primary:hover {
    background: #1abc9c;
}
</style>
</head>
<body>

<div class="main-content">
  <div class="container-glass">
    <h3 class="text-center mb-4">Create New User</h3>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="confirm" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control" required>
          <option value="staff">Staff</option>
          <option value="viewer">Viewer</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary w-100">Register User</button>
    </form>
  </div>
</div>

</body>
</html>
