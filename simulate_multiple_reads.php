<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mortuary_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Tags and locations to simulate
$tags = ["TAG-1001", "TAG-1002", "TAG-1003"];
$locations = ["FRIDGE-1", "FRIDGE-2", "LOADING-BAY"];

// Simulate reads for each tag
foreach ($tags as $tag) {
    $location = $locations[array_rand($locations)];
    $temperature = rand(2, 12);
    $timestamp = date("Y-m-d H:i:s");

    // Insert read event
    $stmt = $conn->prepare("INSERT INTO read_events (tag_id, timestamp, location, temperature, battery, event_type) VALUES (?, ?, ?, ?, ?, ?)");
    $battery = rand(20, 100);
    $event_type = 'READ';
    $stmt->bind_param("sssdis", $tag, $timestamp, $location, $temperature, $battery, $event_type);
    $stmt->execute();
    $stmt->close();

    // Check for temperature breach
    if ($temperature > 8) {
        $stmt = $conn->prepare("INSERT INTO alerts (tag_id, type, timestamp, details) VALUES (?, ?, ?, ?)");
        $alert_type = 'TEMP_BREACH';
        $details = "Temperature: {$temperature}°C at {$location}";
        $stmt->bind_param("ssss", $tag, $alert_type, $timestamp, $details);
        $stmt->execute();
        $stmt->close();
    }

    echo "Simulated read for $tag at $location with temp {$temperature}°C<br>";
}

$conn->close();
?>
