<?php
session_start();
include('db_connect.php');
include('audit.php');

// 🔐 Restrict access (admin only)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

// Fetch all logs (latest first)
$result = $conn->query("
  SELECT logs.*, users.username 
  FROM logs 
  LEFT JOIN users ON logs.user_id = users.id 
  ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Activity Logs | MMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  body {
    background-color: #000;
    color: #fff;
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', sans-serif;
  }

  .container {
    background: rgba(139, 0, 0, 0.85);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(139, 0, 0, 0.8);
    margin-top: 40px;
  }

  h2 {
    text-align: center;
    color: #fff;
    margin-bottom: 25px;
    font-weight: 700;
  }

  /* ✅ Table Styling */
  .table {
    background-color: #000;
    color: #fff;
    border-collapse: collapse;
    width: 100%;
    border-radius: 10px;
    overflow: hidden;
  }

  .table thead {
    background-color: rgba(139, 0, 0, 0.9);
    color: #fff;
  }

  .table th,
  .table td {
    border: 1px solid rgba(255, 255, 255, 0.15);
    padding: 10px;
  }

  .table tbody tr:hover {
    background-color: rgba(139, 0, 0, 0.6);
    transition: 0.3s ease;
  }

  /* ✅ Back Button */
  .btn-back {
    background-color: rgba(139, 0, 0, 0.9);
    color: #fff;
    border: none;
    margin-bottom: 20px;
    transition: all 0.3s ease;
  }

  .btn-back:hover {
    background-color: #fff;
    color: #000;
    transform: scale(1.05);
  }
</style>
</head>
<body>

<div class="overlay"></div>

<div class="container">
  <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
  <h2>🧾 Activity Logs</h2>

  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>User</th>
        <th>Action</th>
        <th>Details</th>
        <th>IP Address</th>
        <th>Date & Time</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username'] ?? 'Unknown User') ?></td>
            <td><?= htmlspecialchars($row['action']) ?></td>
            <td><?= htmlspecialchars($row['details']) ?></td>
            <td><?= htmlspecialchars($row['ip_addr']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center">No logs recorded yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>
