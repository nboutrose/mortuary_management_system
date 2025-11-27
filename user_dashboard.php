<?php
// --- DEBUG MODE ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_start();

session_start();
include 'db_connect.php';
include 'sidebar_user.php'; // Your fixed sidebar

// Restrict access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'user' && $_SESSION['role'] !== 'tracker')) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$message = "";

// --- Handle password change ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new_password'])) {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE username=?");
    $stmt->bind_param("ss", $new_password, $username);
    if ($stmt->execute()) {
        $message = "✅ Password updated successfully!";
    } else {
        $message = "❌ Failed to update password!";
    }
    $stmt->close();
}

// --- Fetch deceased details linked to this user ---
$stmt = $conn->prepare("SELECT * FROM corpses WHERE rfid_code = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$deceased_result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a2e0b5e3ad.js" crossorigin="anonymous"></script>
<style>
/* --- Body & Overlay --- */
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: url('images/index.jpg') no-repeat center center fixed;
  background-size: cover;
  color: #fff;
  position: relative;
  min-height: 100vh;
  overflow-x: hidden;
}
body::before {
  content: "";
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.55);
  z-index: -1;
}

/* --- Main Content --- */
.main-content {
  margin-left: 260px; /* matches sidebar width */
  padding: 40px 30px;
  transition: margin-left 0.3s ease-in-out;
}

/* --- Card Styles --- */
.card {
  background: rgba(50, 50, 50, 0.75); /* semi-transparent grey */
  color: #fff; /* white text */
  border: 1px solid rgba(255,255,255,0.15);
  border-radius: 15px;
  padding: 25px;
  backdrop-filter: blur(5px);
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
  margin-bottom: 30px;
  position: relative;
}

/* --- Buttons --- */
.btn-teal {
  background-color: #1ABC9C;
  color: #fff;
  border: none;
  border-radius: 8px;
}
.btn-teal:hover {
  background-color: #17a589;
  color: #fff;
}

/* --- Table --- */
.table {
  background: rgba(255,255,255,0.85); /* semi-transparent white */
  border-radius: 10px;
}
.table th, .table td {
  color: #000; /* black text for readability */
  text-align: center;
  vertical-align: middle;
  border: 1px solid rgba(0,0,0,0.1);
}
.table thead th {
  background: rgba(26,188,156,0.3); /* subtle teal header */
}

/* --- Welcome Header --- */
h2.text-center {
  color: #fff;
}

/* --- Eye icon --- */
.password-wrapper {
  position: relative;
}
.password-wrapper input {
  padding-right: 40px;
}
.password-wrapper .toggle-password {
  position: absolute;
  top: 50%;
  right: 15px;
  transform: translateY(-50%);
  cursor: pointer;
  color: #76c7b7;
}

/* --- Mobile Sidebar Toggle --- */
.hamburger {
  display: none;
  position: fixed;
  top: 15px; left: 15px;
  background: rgba(26,188,156,0.9);
  border: none;
  padding: 10px;
  border-radius: 8px;
  z-index: 3000;
}
.hamburger i {
  color: #fff;
  font-size: 20px;
}

/* --- Responsive --- */
@media (max-width: 992px) {
  .main-content {
    margin-left: 0;
    padding-top: 70px;
  }
  .hamburger {
    display: block;
  }
  #sidebar {
    transform: translateX(-100%);
    transition: transform 0.3s ease-in-out;
  }
  #sidebar.active {
    transform: translateX(0);
  }
}
</style>
</head>
<body>

<!-- Sidebar -->
<?php include 'sidebar_user.php'; ?>

<!-- Hamburger for mobile -->
<button class="hamburger" id="toggleBtn"><i class="fas fa-bars"></i></button>

<!-- Main Content -->
<div class="main-content">
  <h2 class="text-center mb-4">Welcome, <?= htmlspecialchars($username) ?></h2>

  <?php if ($message): ?>
    <div class="alert alert-info text-center"><?= $message ?></div>
  <?php endif; ?>

  <!-- Deceased Details -->
  <div class="card">
    <h4 class="mb-3">Your Deceased Details</h4>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>RFID Code</th>
            <th>Deceased Name</th>
            <th>Drawer (Location)</th>
            <th>Status</th>
            <th>Date Received</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($deceased_result->num_rows > 0): ?>
            <?php while($row = $deceased_result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['rfid_code']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['date_received']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-center">No deceased records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Change Password -->
  <div class="card">
    <h4 class="mb-3">Change Password</h4>
    <form method="POST">
      <div class="mb-3 password-wrapper">
        <label for="new_password" class="form-label">Enter New Password</label>
        <input type="password" class="form-control" id="new_password" name="new_password" required>
        <span class="toggle-password" id="togglePassword"><i class="fas fa-eye"></i></span>
      </div>
      <button type="submit" class="btn btn-teal w-100">Update Password</button>
    </form>
  </div>
</div>

<script>
const toggleBtn = document.getElementById('toggleBtn');
const sidebar = document.getElementById('sidebar');
toggleBtn.addEventListener('click', () => sidebar.classList.toggle('active'));

const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('new_password');

togglePassword.addEventListener('click', () => {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    togglePassword.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
});
</script>

</body>
</html>
