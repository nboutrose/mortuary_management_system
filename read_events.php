<?php
$conn = new mysqli("localhost", "root", "", "mortuary_db");
if ($conn->connect_error) { 
    die("<div class='alert alert-danger text-center'>Connection failed: " . $conn->connect_error . "</div>");
}
   include 'sidebar_admin.php'; // your sidebar include

// Restrict access to admin only
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RFID Events & Alerts | Mortuary Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: url('images/logo.png.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            color: #ECF0F1;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: -1;
            backdrop-filter: blur(4px);
        }

        /* Hamburger */
        .menu-toggle {
            position: fixed;
            top: 15px;
            left: 20px;
            background: rgba(0,0,0,0.6);
            border: none;
            color: #A9DFBF;
            font-size: 1.5rem;
            border-radius: 8px;
            z-index: 1001;
        }

        /* Container */
        .content {
            margin-left: 260px;
            padding: 40px 20px;
            transition: 0.3s;
        }

        .container-box {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.15);
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
        }

        h2 {
            color: #A9DFBF;
            border-left: 4px solid #A9DFBF;
            padding-left: 12px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        table {
            background: rgba(0,0,0,0.4);
            color: #ECF0F1;
            border-radius: 12px;
        }

        th {
            color: #A9DFBF;
        }

        td {
            color: #F8F9F9;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                padding-top: 60px;
                overflow: hidden;
            }
            .sidebar.active {
                width: 220px;
            }
            .content {
                margin-left: 0;
                padding-top: 70px;
            }
        }
    </style>
</head>
<body>

<!-- Hamburger Button -->
<button class="menu-toggle" id="menuToggle"><i class="fa fa-bars"></i></button>
<!-- Main Content -->
<div class="content">
    <div class="container-box">
        <h2>Read Events</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Tag ID</th>
                        <th>Location</th>
                        <th>Temperature (°C)</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM read_events ORDER BY timestamp DESC");
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['tag_id']}</td>
                                <td>{$row['location']}</td>
                                <td>{$row['temperature']}</td>
                                <td>{$row['timestamp']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center text-muted'>No read events found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <h2>Alerts</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Tag ID</th>
                        <th>Type</th>
                        <th>Details</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM alerts ORDER BY timestamp DESC");
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['tag_id']}</td>
                                <td>{$row['type']}</td>
                                <td>{$row['details']}</td>
                                <td>{$row['timestamp']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center text-muted'>No alerts available.</td></tr>";
                }

                $conn->close();
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('active');
});
</script>
</body>
</html>
