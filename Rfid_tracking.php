<?php
session_start();
include('db_connect.php'); // ensures DB connection
include "auth.php";
require_once 'helpers.php';

// Only allow admin and staff
if (!in_array($_SESSION['role'], ['admin','staff'])) {
    header("Location: login.php");
    exit();
}

// Handle search
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $query = $conn->prepare("SELECT * FROM corpses WHERE rfid_tag LIKE ? OR name LIKE ?");
    $like = "%$search%";
    $query->bind_param("ss", $like, $like);
} else {
    $query = $conn->prepare("SELECT * FROM corpses");
}

$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>RFID Tracking | MMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('images/logo.png.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      min-height: 100vh;
    }
    .container {
      background: rgba(139, 0, 0, 0.8);
      padding: 30px;
      border-radius: 10px;
      margin-top: 50px;
    }
    table {
      background: #aa1e1eff;
      color: #fff;
    }
    input.form-control {
      background: #fff;
      border: 1px solid #fff;
      color: #fff;
    }
    input.form-control:focus {
      background: #aa1e1eff;
      color: #fff;
      box-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
    }
    .btn-dark {
      background-color: #aa1e1eff;
      border: none;
    }
    .btn-dark:hover {
      background-color: #aa1e1eff;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-center mb-4">RFID Tracking System</h2>

    <form method="get" class="d-flex mb-3">
      <input type="text" name="search" class="form-control me-2" placeholder="Search by RFID or Name" value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-dark">Search</button>
    </form>

    <table class="table table-bordered table-dark table-striped text-center">
      <thead>
        <tr>
          <th>ID</th>
          <th>RFID Tag</th>
          <th>Name</th>
          <th>Gender</th>
          <th>Date Received</th>
          <th>Location</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id']; ?></td>
              <td><?= $row['rfid_tag']; ?></td>
              <td><?= $row['name']; ?></td>
              <td><?= $row['gender']; ?></td>
              <td><?= $row['date_received']; ?></td>
              <td><?= $row['location']; ?></td>
              <td><?= $row['status']; ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7">No records found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="text-center mt-4">
      <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </div>
  </div>
</body>
</html>

