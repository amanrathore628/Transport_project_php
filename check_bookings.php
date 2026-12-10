<?php
require_once 'config.php';

// Show bookings table structure
$result = $conn->query("DESCRIBE bookings");
echo "<h2>Bookings Table Structure:</h2>";
echo "<pre>";
while ($row = $result->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

// Show sample data
$result = $conn->query("SELECT * FROM bookings LIMIT 1");
echo "<h2>Sample Booking Data:</h2>";
echo "<pre>";
if ($row = $result->fetch_assoc()) {
    print_r($row);
} else {
    echo "No bookings found";
}
echo "</pre>";
?> 