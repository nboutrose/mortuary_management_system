<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'db_connect.php';
require_once 'auth.php';
require_once 'helpers.php';

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); 
    exit();
}

// Fetch logs
$logs = $conn->query("
    SELECT logs.id, users.username, logs.action, logs.details, logs.created_at
    FROM logs
    LEFT JOIN users ON logs.user_id = users.id
    ORDER BY logs.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Audit Logs | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #ECF0F1;
}
body::before {
    content:"";
    position:fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.55); z-index:-1; backdrop-filter: blur(3px);
}
.main-content { margin-left:260px; padding:40px; transition: margin-left 0.3s ease; }
.container-glass { backdrop-filter: blur(15px); background: rgba(20,20,20,0.55); border-radius:20px; padding:30px; box-shadow:0 0 25px rgba(0,0,0,0.3); }
.table th { background: rgba(255,255,255,0.08); color:#e0e0e0; }
.table td { background: rgba(0,0,0,0.2); color:#fff; }
</style>
</head>
<body>

<?php include 'sidebar_admin.php'; ?>

<!-- Main Content -->
<div class="main-content">
    <div class="container-glass">
        <h2 class="text-center mb-4">Audit Logs</h2>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($logs->num_rows > 0): ?>
                    <?php while($row = $logs->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']); ?></td>
                            <td><?= htmlspecialchars($row['username']); ?></td>
                            <td><?= htmlspecialchars($row['action']); ?></td>
                            <td><?= htmlspecialchars($row['details']); ?></td>
                            <td><?= htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No logs found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
