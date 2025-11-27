<?php
include 'db_connect.php';
require_once 'audit.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST required']);
    exit();
}

$rfid_tag = $_POST['rfid_tag'] ?? '';
$new_location = $_POST['location'] ?? null;
$current_temp = isset($_POST['temp']) ? floatval($_POST['temp']) : null;

if (empty($rfid_tag)) {
    http_response_code(400);
    echo json_encode(['error' => 'rfid_tag required']);
    exit();
}

$stmt = $conn->prepare("SELECT id, location, status FROM corpses WHERE rfid_tag = ?");
$stmt->bind_param("s", $rfid_tag);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    $corpse_id = $row['id'];
    $old_location = $row['location'];
    $moved = false;

    if ($new_location && $new_location !== $old_location) {
        $moved = true;
        $update = $conn->prepare("UPDATE corpses SET location = ?, status = 'Stored' WHERE id = ?");
        $update->bind_param("si", $new_location, $corpse_id);
        $update->execute();

        $msg = "Corpse RFID {$rfid_tag} moved from {$old_location} to {$new_location}";
        $conn->query("INSERT INTO notifications (corpse_id, message, type, date_created) VALUES ($corpse_id, '$msg', 'alert', NOW())");

        log_action($conn, null, "RFID movement", $msg);
    } else {
        log_action($conn, null, "RFID scanned", "rfid=$rfid_tag no movement");
    }

    if (!is_null($current_temp) && $current_temp > 5.0) {
        $msg = "Temperature breach for RFID {$rfid_tag}: {$current_temp}°C";
        $conn->query("INSERT INTO notifications (corpse_id, message, type, date_created) VALUES ($corpse_id, '$msg', 'alert', NOW())");
        log_action($conn, null, "Temperature alert", $msg);
    }

    echo json_encode(['ok' => true, 'message' => 'RFID updated', 'moved' => $moved]);
} else {
    $msg = "Unknown RFID scanned: {$rfid_tag}";
    $conn->query("INSERT INTO notifications (corpse_id, message, type, date_created) VALUES (NULL, '$msg', 'warning', NOW())");
    log_action($conn, null, "Unknown RFID scanned", $msg);

    http_response_code(404);
    echo json_encode(['error' => 'Tag not found']);
}
?>
