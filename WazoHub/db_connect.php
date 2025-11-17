<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "wazohub_db"; // Make sure this database exists in phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
