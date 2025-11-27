<?php
session_start();
include 'db_connect.php';
include 'sidebar_admin.php';

// Check if user is logged in and is staff
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}


// Fetch stats
$total_corpses = $conn->query("SELECT COUNT(*) AS total FROM corpses")->fetch_assoc()['total'];
$total_staff = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='staff'")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='user'")->fetch_assoc()['total'];
$total_nextofkin = $conn->query("SELECT COUNT(*) AS total FROM next_of_kin")->fetch_assoc()['total'];

// Fetch corpse records
$corpses = $conn->query("SELECT * FROM corpses ORDER BY date_received DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    min-height: 100vh;
    background: url('images/index.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #ECF0F1;
}

body::before {
    content: "";
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.55);
    z-index:-1;
    backdrop-filter: blur(3px);
}

.main-content {
    margin-left: 250px;
    padding: 40px;
}

h2 { font-weight: 600; color: #F8F9F9; }
p { color: #D6DBDF; }

.card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    color: #F8F9F9;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}
.card h3 { font-size: 2rem; color: #A9DFBF; }

.table-container {
    background: rgba(34, 34, 34, 0.65);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    margin-top: 30px;
}
</style>
</head>
<body>

<div class="main-content">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['username']); ?></h2>
    <p>System Overview</p>

    <!-- Stats Cards -->
    <div class="row g-3 mt-4">
        <div class="col-md-3"><div class="card p-3 text-center"><h3><?= $total_corpses; ?></h3><p>Registered Corpses</p></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><h3><?= $total_staff; ?></h3><p>Registered Staff</p></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><h3><?= $total_users; ?></h3><p>Registered Users</p></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><h3><?= $total_nextofkin; ?></h3><p>Next of Kin</p></div></div>
    </div>

    <hr>

    <h4>Registered Corpses</h4>
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>RFID Code</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Date Received</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>RFID Tag</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($corpses->num_rows > 0): ?>
                        <?php while ($row = $corpses->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']); ?></td>
                                <td><?= htmlspecialchars($row['rfid_code']); ?></td>
                                <td><?= htmlspecialchars($row['name']); ?></td>
                                <td><?= htmlspecialchars($row['gender']); ?></td>
                                <td><?= htmlspecialchars($row['date_received']); ?></td>
                                <td><?= htmlspecialchars($row['location']); ?></td>
                                <td><?= htmlspecialchars($row['status']); ?></td>
                                <td><?= htmlspecialchars($row['rfid_tag']); ?></td>
                                <td><?= htmlspecialchars($row['created_at']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center">No corpses found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <hr>

    <h4>Live RFID Readings (Auto Updates)</h4>
    <div class="table-container">
        <div class="table-responsive">
            <table class="table align-middle" id="liveTable">
                <thead>
                    <tr>
                        <th>Tag ID</th>
                        <th>Location</th>
                        <th>Temperature (°C)</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody id="liveData">
                    <tr><td colspan="4" class="text-center">Loading live data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function fetchLiveData() {
    fetch('fetch_data.php')
        .then(response => response.json())
        .then(data => {
            let tbody = document.getElementById('liveData');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No live data</td></tr>';
                return;
            }

            data.forEach(row => {
                tbody.innerHTML += `
                    <tr>
                        <td>${row.tag_id}</td>
                        <td>${row.location}</td>
                        <td>${row.temperature}</td>
                        <td>${row.timestamp}</td>
                    </tr>
                `;
            });
        })
        .catch(error => console.error('Error fetching live data:', error));
}

setInterval(fetchLiveData, 5000);
fetchLiveData();
</script>

</body>
</html>
