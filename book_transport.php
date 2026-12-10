<?php
session_start();
include 'db_connect.php'; // or config.php if you use that

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['transport_id'])) {
    $transport_id = $_POST['transport_id'];

    // Replace with actual user ID after login system is added
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

    $sql = "INSERT INTO bookings (user_id, transport_id) VALUES ('$user_id', '$transport_id')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Transport booked successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
