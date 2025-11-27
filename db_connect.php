<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mortuary_db"; // Make sure this matches your phpMyAdmin name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
