<?php
header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mortuary_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed"]));
}

// Fetch latest read events
$events = [];
$result = $conn->query("SELECT * FROM read_events ORDER BY timestamp DESC LIMIT 10");
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

// Fetch latest alerts
$alerts = [];
$result2 = $conn->query("SELECT * FROM alerts ORDER BY timestamp DESC LIMIT 10");
while ($row = $result2->fetch_assoc()) {
    $alerts[] = $row;
}

$conn->close();

// Return both events and alerts as JSON
echo json_encode([
    "events" => $events,
    "alerts" => $alerts
]);
?>
