<?php
// --- DEBUG MODE ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db_connect.php'; 

$error = "";
$debug = ""; // Inline debug messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    
    if (!isset($conn) || $conn->connect_error) {
        $error = "Fatal Error: Database connection failed.";
        $debug = "Debug: " . (isset($conn) ? $conn->connect_error : 'Connection variable $conn not set.');
        // Stop execution here if no connection
    } elseif (empty($username) || empty($password)) {
        $error = "⚠ Please enter both username and password.";
        $debug = "Debug: Username or password field empty.";
    } else {
        $stmt = $conn->prepare("SELECT username, password, role FROM users WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            $debug = "Debug: Executed query for username '{$username}'. Rows found: " . $stmt->num_rows;

            if ($stmt->num_rows === 1) {
           
                $stmt->bind_result($db_username, $db_password, $db_role);
                $stmt->fetch();
                
                
                $debug .= " | Retrieved Role: {$db_role}.";

                if (password_verify($password, $db_password)) {
                    $_SESSION['username'] = $db_username;
                    $_SESSION['role'] = $db_role; 

                    $debug = "Debug: Password verified for user '{$db_username}' with role '{$db_role}'.";

                    
                    $role = strtolower(trim($db_role));

                    // Redirect based on role
                    if ($role === 'admin') {
                        header("Location: admin_dashboard.php");
                        exit();
                    } elseif ($role === 'staff') {
                        header("Location: staff_dashboard.php");
                        exit();
                    } elseif ($role === 'user' || $role === 'tracker') {
                        header("Location: user_dashboard.php");
                        exit();
                    } else {
                        $error = "⚠ Login successful, but user has an unmapped role: " . htmlspecialchars($db_role);
                        $debug = "Debug: Role '{$db_role}' not mapped to a dashboard.";
                    }
                } else {
                    $error = " Incorrect password!";
                    $debug .= " | Debug: Password verification failed.";
                }
            } else {
                $error = "⚠ Username not found!";
                $debug .= " | Debug: Username '{$username}' does not exist in DB.";
            }

            $stmt->close();
        } else {
            $error = " Database error!";
            $debug = "Debug: Prepare failed - " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Mortuary Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    
        body {
            background: url('images/logo.png.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #ECF0F1;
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

        .card-login {
            /* Using darker background and teal border/shadow */
            background: rgba(20,20,20,0.9); 
            backdrop-filter: blur(5px);
            border: 1px solid rgba(26, 188, 156, 0.4); 
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(26, 188, 156, 0.2); 
            padding: 30px 25px;
            width: 380px;
            color: #F8F9F9;
        }

        .card-login h3 {
            text-align: center;
            margin-bottom: 25px;
            /* Teal Heading Color */
            color: #1ABC9C; 
            font-weight: 600;
        }

        .form-control {
            background: rgba(0,0,0,0.4);
            /* Teal Input Border */
            border: 1px solid rgba(26, 188, 156, 0.3); 
            color: #ECF0F1;
            border-radius: 12px;
            padding: 10px 12px;
        }

        .form-control:focus {
            background: rgba(0,0,0,0.6);
            /* Teal Focus Border */
            border-color: #1ABC9C; 
            color: #ECF0F1;
            /* Teal Focus Shadow */
            box-shadow: 0 0 8px rgba(26, 188, 156, 0.8); 
        }

        .btn-primary {
            background-color: #1ABC9C; 
            border: none;
            border-radius: 12px;
            padding: 10px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            /* Darker Teal on Hover */
            background-color: #16a085; 
        }

        a {
            /* Teal Link Color */
            color: #1ABC9C; 
        }

        a:hover {
            text-decoration: underline;
        }

        .alert {
            background: rgba(139,0,0,0.7);
            border: none;
            color: #fff;
            border-radius: 12px;
        }

        .debug {
            background: rgba(255,255,255,0.1);
            color: #ff0;
            padding: 5px;
            font-size: 0.8em;
            margin-top: 5px;
            border-radius: 4px;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #ECF0F1;
            z-index: 100;
            padding: 5px;
        }
    </style>
</head>
<body>
<div class="card-login">
    <h3> Mortuary Management Login</h3>

    <?php if (!empty($error)) echo '<div class="alert text-center">'.$error.'</div>'; ?>
    <?php if (!empty($debug)) echo '<div class="debug">'.$debug.'</div>'; ?>

    <form method="post" action="">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3 password-container">
            <label>Password</label>
            <input type="password" name="password" id="passwordField" class="form-control" required>
            <span class="toggle-password" id="togglePassword"><i class="fa-solid fa-eye"></i></span>
        </div>
        <div class="text-end mb-3"><a href="forget_password.php" style="font-size: 0.9em;">Forget Password?</a></div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const passwordField = document.getElementById('passwordField');
togglePassword.addEventListener('click', function () {
    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordField.setAttribute('type', type);
    this.querySelector('i').classList.toggle('fa-eye');
    this.querySelector('i').classList.toggle('fa-eye-slash');
});
</script>
</body>
</html>