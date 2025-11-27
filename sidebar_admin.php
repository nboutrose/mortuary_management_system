<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
/* --- Sidebar Styling --- */
.sidebar {
  position: fixed;
  left: 0;
  top: 0;
  height: 100%;
  width: 260px;
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(10px);
  border-right: 1px solid rgba(255,255,255,0.1);
  padding-top: 30px;
  display: flex;
  flex-direction: column;
  z-index: 1000;
  color: #ECF0F1;
  font-family: 'Poppins', sans-serif;
  transition: transform 0.3s ease-in-out;
}

/* Sidebar Header */
.sidebar h2 {
  color: #1ABC9C;
  text-align: center;
  margin-bottom: 30px;
  font-weight: 600;
}

/* Links */
.sidebar a {
  display: block;
  padding: 12px 25px;
  color: #ECF0F1;
  text-decoration: none;
  font-size: 16px;
  transition: all 0.3s ease;
  border-left: 3px solid transparent;
  border-radius: 8px;
}

.sidebar a:hover {
  background: rgba(26,188,156,0.15);
  border-left: 3px solid #1ABC9C;
  color: #1ABC9C;
}

.sidebar a.active {
  background: rgba(26,188,156,0.2);
  border-left: 3px solid #1ABC9C;
  color: #1ABC9C;
}

/* Logout Button */
.sidebar a.btn-logout {
  background: #1ABC9C;
  color: #fff !important;
  margin-top: auto;
  text-align: center;
}

/* Mobile Sidebar */
.hamburger {
  display: none;
  position: fixed;
  top: 15px;
  left: 15px;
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

@media (max-width: autofill) {
  .sidebar {
    transform: translateX(-100%);
  }
  .sidebar.active {
    transform: translateX(0);
  }
}
</style>

<!-- Hamburger button for mobile -->
<button class="hamburger" id="toggleBtn"><i class="fas fa-bars"></i></button>

<div class="sidebar" id="sidebar">
  <h2>Admin Panel</h2>
  <a href="admin_dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_dashboard.php'?'active':'' ?>">Dashboard</a>
  <a href="manage_corpses.php" class="<?= basename($_SERVER['PHP_SELF'])=='manage_corpses.php'?'active':'' ?>">Manage Corpses</a>
  <a href="register_staff.php" class="<?= basename($_SERVER['PHP_SELF'])=='register_staff.php'?'active':'' ?>">Register Staff</a>
  <a href="register_next_of_kin.php" class="<?= basename($_SERVER['PHP_SELF'])=='register_next_of_kin.php'?'active':'' ?>">Next of Kin</a>
  <a href="audit_logs.php" class="<?= basename($_SERVER['PHP_SELF'])=='audit_logs.php'?'active':'' ?>">Audit logs</a>
  <a href="settings.php" class="<?= basename($_SERVER['PHP_SELF'])=='settings.php'?'active':'' ?>">Settings</a>
  <a href="logout.php" class="btn-logout">Logout</a>
</div>

<script>
const toggleBtn = document.getElementById('toggleBtn');
const sidebar = document.getElementById('sidebar');
toggleBtn.addEventListener('click', () => sidebar.classList.toggle('active'));
</script>
