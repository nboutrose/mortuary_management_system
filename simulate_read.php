<?php
$servername = "localhost";
$username = "root"; // default XAMPP user
$password = "";     // default XAMPP password
$dbname = "mortuary_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$tag_id = $_GET['tag_id'] ?? 'TAG-1001';
$location = $_GET['location'] ?? 'FRIDGE-1';
$temperature = $_GET['temperature'] ?? rand(2, 12);
$timestamp = date("Y-m-d H:i:s");

// insert read event
$stmt = $conn->prepare("INSERT INTO read_events (tag_id, timestamp, location, temperature, battery, event_type) VALUES (?, ?, ?, ?, ?, ?)");
$event_type = 'READ';
$battery = rand(20, 100);
$stmt->bind_param("sssdis", $tag_id, $timestamp, $location, $temperature, $battery, $event_type);
$stmt->execute();
$stmt->close();

// simple rule: temperature breach
if ($temperature > 8) {
    $stmt = $conn->prepare("INSERT INTO alerts (tag_id, type, timestamp, details) VALUES (?, ?, ?, ?)");
    $alert_type = 'TEMP_BREACH';
    $details = "Temperature:{ $temperature}°C at $location";
    $stmt->bind_param("ssss", $tag_id, $alert_type, $timestamp, $details);
    $stmt->execute();
    $stmt->close();
}

echo "Read event recorded for $tag_id at $location with temp {$temperature}°C";
$conn->close();
?>
