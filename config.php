<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "transport_db"; // Ensure this matches your database name in phpMyAdmin

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
