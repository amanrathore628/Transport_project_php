<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    die("Access denied.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'], $_POST['action'])) {
    $request_id = intval($_POST['request_id']);
    $action = $_POST['action'];
    if ($action === 'accept') {
        // Get request data
        $result = $conn->query("SELECT * FROM transport_requests WHERE request_id = $request_id");
        if ($row = $result->fetch_assoc()) {
            // Insert into transports
            $stmt = $conn->prepare("INSERT INTO transports (from_city, to_city, date, time, vehicle_type, contact, user_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
            $stmt->bind_param("ssssssi", $row['from_city'], $row['to_city'], $row['date'], $row['time'], $row['vehicle_type'], $row['contact'], $row['user_id']);
            $stmt->execute();
            // Delete from requests
            $conn->query("DELETE FROM transport_requests WHERE request_id = $request_id");
            echo "<p style='color:green;font-weight:bold;'>Request accepted and moved to active transports. <a href='manage_requests.php'>Back to requests</a></p>";
        } else {
            echo "<p style='color:red;font-weight:bold;'>Request not found. <a href='manage_requests.php'>Back to requests</a></p>";
        }
    } elseif ($action === 'reject') {
        // Update status to rejected
        $conn->query("UPDATE transport_requests SET status = 'rejected' WHERE request_id = $request_id");
        echo "<p style='color:#f44336;font-weight:bold;'>Request rejected. <a href='manage_requests.php'>Back to requests</a></p>";
    } else {
        echo "<p style='color:red;font-weight:bold;'>Invalid action. <a href='manage_requests.php'>Back to requests</a></p>";
    }
} else {
    echo "<p style='color:red;font-weight:bold;'>Invalid request. <a href='manage_requests.php'>Back to requests</a></p>";
}
?> 