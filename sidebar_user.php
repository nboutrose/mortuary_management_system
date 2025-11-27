<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>

<!-- Sidebar for User Dashboard -->
<style>
  /* Sidebar styling */
  .sidebar {
    position: fixed;
    left: 0;
    top: 0;
    height: 100%;
    width: 250px;
    background: rgba(15, 20, 20, 0.6);
    backdrop-filter: blur(12px);
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 25px;
    display: flex;
    flex-direction: column;
    z-index: 1000;
  }

  .sidebar h2 {
    color: #1ABC9C;
    text-align: center;
    margin-bottom: 35px;
    font-weight: 600;
    font-size: 22px;
  }

  .sidebar a {
    display: block;
    padding: 12px 24px;
    color: #ECF0F1;
    text-decoration: none;
    font-size: 16px;
    border-left: 3px solid transparent;
    transition: all 0.3s ease;
  }

  .sidebar a:hover {
    background: rgba(26, 188, 156, 0.15);
    border-left: 3px solid #1ABC9C;
    color: #1ABC9C;
  }

  .sidebar a.active {
    background: rgba(26, 188, 156, 0.25);
    border-left: 3px solid #1ABC9C;
    color: #1ABC9C;
  }

  .sidebar a i {
    margin-right: 10px;
  }

  /* Page content */
  .content {
    margin-left: 260px;
    padding: 30px;
  }

  @media (max-width: 768px) {
    .sidebar {
      width: 200px;
      transform: translateX(-100%);
      transition: transform 0.3s ease;
    }

    .sidebar.active {
      transform: translateX(0);
    }

    .content {
      margin-left: 0;
      padding-top: 70px;
    }
  }
</style>

<div class="sidebar" id="sidebar">
  <h2>MMS User</h2>
  <a href="home.php" class="<?= basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : '' ?>"><i class="fas fa-home"></i> Home</a>
  <a href="user_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'user_dashboard.php' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
  <a href="about_us.php" class="<?= basename($_SERVER['PHP_SELF']) == 'about_us.php' ? 'active' : '' ?>"><i class="fas fa-info-circle"></i> About Us</a>
<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>
<script>
  // Optional: For mobile toggle
  const toggleBtn = document.getElementById('toggleBtn');
  const sidebar = document.getElementById('sidebar');
  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => sidebar.classList.toggle('active'));
  }
</script>
