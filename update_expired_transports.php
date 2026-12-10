<?php
include 'db_connect.php';

// Update expired transports
$sql = "UPDATE transports 
        SET status = 'expired' 
        WHERE (end_date < CURDATE() OR date < CURDATE()) 
        AND status = 'active'";

if ($conn->query($sql)) {
    echo "Expired transports updated successfully";
} else {
    echo "Error updating expired transports: " . $conn->error;
}

$conn->close();
?> 