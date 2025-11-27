<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_connect.php';
include 'auth.php';
check_access(['admin', 'staff']);
include_sidebar();

// Only allow Admin and Staff to access this page
if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: dashboard.php");
    exit();
}

$message = "";

// Initialize variables
$error = '';
$success = '';
$updatedCount = 0;
$login_info = '';

// --- Handle POST: Add Corpse ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $gender = trim($_POST['gender']);
    $date = trim($_POST['date_received']);
    $location = trim($_POST['location']);
    $status = trim($_POST['status']);

    $conn->begin_transaction();
    try {
        // Generate unique RFID
        do {
            $rfid_code = 'RFID' . strtoupper(bin2hex(random_bytes(6)));
            $stmt_check = $conn->prepare("SELECT COUNT(*) FROM corpses WHERE rfid_code = ?");
            $stmt_check->bind_param("s", $rfid_code);
            $stmt_check->execute();
            $stmt_check->bind_result($count);
            $stmt_check->fetch();
            $stmt_check->close();
        } while ($count > 0);

        $rfid_tag = $rfid_code;
        $hashed_rfid = password_hash($rfid_code, PASSWORD_DEFAULT);

        // Create tracker login
        $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'tracker')");
        $stmt_user->bind_param("ss", $rfid_code, $hashed_rfid);
        if (!$stmt_user->execute()) throw new Exception("Failed to create tracker login.");
        $stmt_user->close();

        // Insert corpse record
        $stmt_corpse = $conn->prepare("INSERT INTO corpses (rfid_code, rfid_tag, name, gender, date_received, location, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt_corpse->bind_param("sssssss", $rfid_code, $rfid_tag, $name, $gender, $date, $location, $status);
        if (!$stmt_corpse->execute()) throw new Exception("Failed to create corpse record.");
        $stmt_corpse->close();

        $conn->commit();
        $success = "Record successfully added!";
        $login_info = "New Tracker Login: <strong>Username:</strong> {$rfid_code} | <strong>Password:</strong> {$rfid_code}";

    } catch (Exception $e) {
        $conn->rollback();
        $error = "Failed to add record: " . $e->getMessage();
    }
}

// --- Handle Delete ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->begin_transaction();
    try {
        $stmt_fetch_rfid = $conn->prepare("SELECT rfid_code FROM corpses WHERE id = ?");
        $stmt_fetch_rfid->bind_param("i", $id);
        $stmt_fetch_rfid->execute();
        $stmt_fetch_rfid->bind_result($rfid_to_delete);
        $stmt_fetch_rfid->fetch();
        $stmt_fetch_rfid->close();

        if ($rfid_to_delete) {
            $stmt_delete_user = $conn->prepare("DELETE FROM users WHERE username = ? AND role = 'tracker'");
            $stmt_delete_user->bind_param("s", $rfid_to_delete);
            $stmt_delete_user->execute();
            $stmt_delete_user->close();
        }

        $stmt_delete_corpse = $conn->prepare("DELETE FROM corpses WHERE id = ?");
        $stmt_delete_corpse->bind_param("i", $id);
        $stmt_delete_corpse->execute();
        $stmt_delete_corpse->close();

        $conn->commit();
        header("Location: manage_corpses.php");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        $error = "Failed to delete record: " . $e->getMessage();
    }
}

// --- Auto-fix missing RFID codes ---
$emptyRecords = $conn->query("SELECT id FROM corpses WHERE rfid_code = '' OR rfid_code IS NULL");
while ($row = $emptyRecords->fetch_assoc()) {
    $id = $row['id'];
    do {
        $rfid_code = 'RFID' . strtoupper(bin2hex(random_bytes(6)));
        $stmt_check = $conn->prepare("SELECT COUNT(*) FROM corpses WHERE rfid_code = ?");
        $stmt_check->bind_param("s", $rfid_code);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();
    } while ($count > 0);

    $rfid_tag = $rfid_code;
    $stmt_update = $conn->prepare("UPDATE corpses SET rfid_code = ?, rfid_tag = ? WHERE id = ?");
    $stmt_update->bind_param("ssi", $rfid_code, $rfid_tag, $id);
    $stmt_update->execute();
    $stmt_update->close();
    $updatedCount++;
}
$emptyRecords->free_result();

// Fetch all corpses
$stmt_fetch = $conn->prepare("SELECT id, rfid_code, rfid_tag, name, gender, date_received, location, status FROM corpses ORDER BY id DESC");
$stmt_fetch->execute();
$result = $stmt_fetch->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Corpses | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    color:#ECF0F1;
}
body::before {
    content:""; position:fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.55); z-index:-1; backdrop-filter: blur(3px);
}
.main-content { padding:40px; margin-left:250px; } 
.container-glass {
    backdrop-filter: blur(15px);
    background: rgba(20,20,20,0.55);
    border-radius:20px; padding:30px;
    box-shadow:0 0 25px rgba(0,0,0,0.3);
}
.table th, .table td {
    white-space: nowrap;
    min-width: 120px;
    background: rgba(0,0,0,0.2);
    color: #fff;
    text-align: center;
}
.table-responsive { overflow-x: auto; }
.form-control, select {
    background: rgba(255,255,255,0.1);
    border:1px solid rgba(255,255,255,0.2);
    color:#fff;
}
.form-control:focus, select:focus {
    background: rgba(255,255,255,0.25);
    border-color:#9fd3c7;
    color:#000;
}
.form-control::placeholder,
select::placeholder {
    color: #fff; 
    opacity: 0.5;    
}
.btn-custom { background: rgba(159,211,199,0.9); border:none; color:#000; font-weight:600; border-radius:8px; }
.btn-custom:hover { background: rgba(159,211,199,1); }
.btn-delete {
    background: #1ABC9C;
    color: #fff;
    font-weight: 600;
    border-radius: 6px;
    border: none;
    padding: 4px 10px;
}
.btn-delete:hover {
    background: #17a589;
}
</style>
</head>
<body>


<div class="main-content">
  <div class="container-glass">
    <h2 class="text-center mb-4">Manage Corpses</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?>
            <div class="alert alert-info-login mt-2 mb-0"><?= $login_info ?></div>
        </div>
    <?php endif; ?>
    <?php if ($updatedCount > 0): ?>
        <div class="alert alert-success text-center">Fixed <?= $updatedCount ?> old record(s) missing RFID codes.</div>
    <?php endif; ?>

    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
        <div class="col-md-2">
            <select name="gender" class="form-control" required>
                <option value="">Gender</option><option>Male</option><option>Female</option>
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="date_received" class="form-control" required></div>
        <div class="col-md-2"><input type="text" name="location" class="form-control" placeholder="Location" required></div>
        <div class="col-md-2">
            <select name="status" class="form-control" required>
                <option>Stored</option><option>Released</option>
            </select>
        </div>
        <div class="col-12 text-center mt-3">
            <button type="submit" class="btn btn-custom px-4">Add Record</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>RFID Code</th>
                    <th>RFID Tag</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Date Received</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['rfid_code']) ?></td>
                    <td><?= htmlspecialchars($row['rfid_tag']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td><?= htmlspecialchars($row['date_received']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>
                        <a href="manage_corpses.php?delete=<?= $row['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$stmt_fetch->close();
$conn->close();
?>
