<?php
session_start();
include 'db_connect.php';
include 'auth.php';
check_access(['admin', 'staff']); // Only admin/staff access
include_sidebar(); // Your fixed sidebar

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $corpse_id = $_POST['corpse_id'];
    $name = $_POST['name'];
    $relationship = $_POST['relationship'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("INSERT INTO next_of_kin (corpse_id, name, relationship, contact) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $corpse_id, $name, $relationship, $contact);

    if ($stmt->execute()) {
        $message = "Next of kin successfully registered!";
    } else {
        $message = "Error: Could not register next of kin.";
    }

    $stmt->close();
}

// Fetch corpses for dropdown
$corpse_query = $conn->query("SELECT id, name FROM corpses ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Next of Kin | MMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Body & Background */
body {
    font-family: "Poppins", sans-serif;
    background: url('images/logo.png.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #ECF0F1;
    margin: 0;
}
body::before {
    content:"";
    position:fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.55); z-index:-1; backdrop-filter: blur(3px);
}

/* Main content offset for fixed sidebar */
.main-content {
    margin-left: 250px; /* Same as sidebar width */
    padding: 40px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Glassy card */
.card {
    background: rgba(34, 34, 34, 0.85);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 16px;
    padding: 30px;
    max-width: 500px;
    width: 100%;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
    color: #fff; /* Teal text color */
}

/* Form labels & inputs */
.form-label { color: #fff; }
.form-control, .form-select {
    background: rgba(255,255,255,0.1);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 8px;
}

/* Placeholder white */
.form-control::placeholder {
    color: #fff;
    opacity: 1;
}

.form-control:focus, .form-select:focus {
    background: rgba(255,255,255,0.2);
    color: #fff;
    border-color: #fff;
    box-shadow: 0 0 0 0.2rem rgba(21,154,130,0.25);
}

/* Dropdown options */
.form-select option {
    background: rgba(30, 30, 30, 0.95);
    color: #fff;
}
.form-select option:hover,
.form-select option:focus,
.form-select option:checked {
    background: #fff !important;
    color: #fff !important;
}

/* Button */
.btn-custom {
    background: #159a82;
    color: #fff;
    border: none;
    border-radius: 8px;
    transition: 0.3s;
}
.btn-custom:hover {
    background: #1abc9c;
}

/* Message Box */
.alert { border-radius: 10px; text-align: center; color: #159a82; }

/* Responsive for small screens */
@media(max-width:992px){
    .main-content {
        margin-left: 0;
        padding: 20px;
        align-items: flex-start; /* Avoid overlap with sidebar */
    }
}
</style>
</head>
<body>

<div class="main-content">
    <div class="card">
        <h3 class="text-center mb-4">Register Next of Kin</h3>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="corpse_id" class="form-label">Select Corpse</label>
                <select name="corpse_id" class="form-select" required>
                    <option value="">-- Select Corpse --</option>
                    <?php while ($row = $corpse_query->fetch_assoc()): ?>
                        <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
            </div>

            <div class="mb-3">
                <label for="relationship" class="form-label">Relationship to Deceased</label>
                <input type="text" name="relationship" class="form-control" placeholder="Enter relationship" required>
            </div>

            <div class="mb-3">
                <label for="contact" class="form-label">Contact Number</label>
                <input type="text" name="contact" class="form-control" placeholder="Enter contact number" required>
            </div>

            <button type="submit" class="btn btn-custom w-100">Register Next of Kin</button>
        </form>
    </div>
</div>

</body>
</html>
