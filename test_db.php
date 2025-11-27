<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Attempting database connection...<br>";

// Include your connection file
include 'db_connect.php'; 

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Database connection successful! Version: " . $conn->server_info;
}

// Now, test the user dashboard query structure
$username_test = 'RFID000000000000'; // Replace with a valid RFID/Username from your DB
$stmt = $conn->prepare("
    SELECT 
        c.rfid_code, c.name AS deceased_name, c.location, c.status, c.date_received,
        n.full_name AS nok_name, n.relationship, n.phone_number, n.contact
    FROM corpses c
    LEFT JOIN next_of_kin n ON c.id = n.corpse_id
    WHERE c.rfid_code = ?
");

if ($stmt === false) {
    die("<br>❌ **Query Prepare Failed!** This is the likely cause. MySQL Error: " . $conn->error);
}

echo "<br>✅ Query prepared successfully. Your tables are correct.<br>";
$stmt->close();
$conn->close();

echo "If you saw the white page before, the error must be a **syntax error** in user_dashboard.php.";

?>