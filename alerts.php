<?php
// Start session only if none exists
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include safely
require_once 'db_connect.php';
require_once 'auth.php';
require_once 'helpers.php';

// Only allow admin and staff
if (!in_array($_SESSION['role'], ['admin','staff'])) {
    header("Location: login.php");
    exit();
}

// Fetch alerts safely
$alerts = $conn->query("SELECT * FROM alerts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alerts | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
/* Body & Background */
body {
    font-family: "Poppins", sans-serif;
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    color:#ECF0F1;
}
body::before {
    content:""; position:fixed; top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.55); z-index:-1; backdrop-filter: blur(3px);
}

/* Sidebar */
#sidebar {
    width:260px; position:fixed; top:0; left:0; height:100%;
    background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);
    padding-top:30px; display:flex; flex-direction:column; z-index:1000;
}
#sidebar h4 { color:#1ABC9C; text-align:center; margin-bottom:30px; font-weight:600; }
#sidebar a {
    display:block; color:#ECF0F1; text-decoration:none; padding:12px 20px;
    font-size:16px; transition: all 0.3s ease; border-left:3px solid transparent; border-radius:8px;
}
#sidebar a:hover, #sidebar a.active {
    background: rgba(26,188,156,0.15); border-left:3px solid #1ABC9C; color:#1ABC9C;
}
#sidebar a.btn-logout { margin-top:auto; background:#1ABC9C; color:#fff !important; text-align:center; }

/* Main Content */
.main-content { margin-left:260px; padding:40px; transition: margin-left 0.3s ease; }
.container-glass {
    backdrop-filter: blur(15px); background: rgba(20,20,20,0.55);
    border-radius:20px; padding:30px; box-shadow:0 0 25px rgba(0,0,0,0.3);
}

/* Table Styling */
.table th { background: rgba(255,255,255,0.08); color:#e0e0e0; }
.table td { background: rgba(0,0,0,0.2); color:#fff; }

/* Hamburger for mobile */
#sidebarToggle {
    display:none; position:fixed; top:15px; left:15px; z-index:1050;
    background: rgba(26,188,156,0.9); border:none; padding:10px; border-radius:8px;
}
#sidebarToggle i { color:#fff; font-size:20px; }

/* Responsive Mobile */
@media(max-width:992px){
    #sidebar { transform: translateX(-100%); position:fixed; transition: transform 0.3s ease; }
    #sidebar.active { transform: translateX(0); }
    .main-content { margin-left:0; padding:20px; }
    #sidebarToggle { display:block; }
}
</style>
</head>
<body>

<!-- Sidebar -->
<div id="sidebar">
    <?php
    $current = basename($_SERVER['PHP_SELF']);
    $links = [
        'dashboard.php'=>'Dashboard',
        'manage_corpses.php'=>'Manage Corpses',
        'register_staff.php'=>'Register Staff',
        'events.php'=>'Events',
        'simulate_read.php'=>'Simulate Read',
        'next_of_kin.php'=>'Next of Kin',
        'alerts.php'=>'Alerts',
        'audit_logs.php'=>'Audit Logs',
        'settings.php'=>'Settings'
    ];
    foreach($links as $file=>$label):
    ?>
        <a href="<?= $file ?>" class="<?= $current==$file?'active':'' ?>"><?= $label ?></a>
    <?php endforeach; ?>
    <a href="logout.php" class="btn-logout">Logout</a>
</div>

<!-- Hamburger -->
<button class="btn" id="sidebarToggle"><i class="bi bi-list"></i></button>

<!-- Main Content -->
<div class="main-content">
    <div class="container-glass">
        <h2 class="text-center mb-4">Alerts</h2>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($alerts->num_rows > 0): ?>
                    <?php while($row = $alerts->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']); ?></td>
                            <td><?= htmlspecialchars($row['message'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['type'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['created_at'] ?? ''); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No alerts found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Hamburger toggle
const sidebar = document.getElementById('sidebar');
const toggle = document.getElementById('sidebarToggle');
toggle.addEventListener('click', () => sidebar.classList.toggle('active'));
</script>
</body>
</html>

<?php $conn->close(); ?>
