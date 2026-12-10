<?php
session_start();
include 'header.php';
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's bookings with transport details
$sql = "SELECT b.*, t.from_city, t.to_city, t.date, t.time, t.vehicle_type, t.contact 
        FROM bookings b 
        JOIN transports t ON b.transport_id = t.id 
        WHERE b.user_id = $user_id 
        ORDER BY b.booking_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Transport Services</title>
    <link rel="stylesheet" href="my_bookings.css">
</head>
<body>
    <!-- Animated floating background shapes -->
    <div class="animated-bg-shape shape1"></div>
    <div class="animated-bg-shape shape2"></div>
    <div class="animated-bg-shape shape3"></div>
    <div class="animated-bg-shape shape4"></div>
    <div class="bookings-container">
        <h2>My Bookings</h2>
        
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="bookings-grid">
                <?php while ($booking = $result->fetch_assoc()): ?>
                    <div class="booking-card">
                        <div class="booking-header">
                            <h3>Booking #<?php echo $booking['id']; ?></h3>
                            <span class="booking-date">
                                <?php echo date('d M Y', strtotime($booking['booking_date'])); ?>
                            </span>
                        </div>
                        
                        <div class="booking-details">
                            <div class="route">
                                <div class="from">
                                    <strong>From:</strong>
                                    <span><?php echo htmlspecialchars($booking['from_city']); ?></span>
                                </div>
                                <div class="to">
                                    <strong>To:</strong>
                                    <span><?php echo htmlspecialchars($booking['to_city']); ?></span>
                                </div>
                            </div>
                            
                            <div class="transport-info">
                                <div class="info-item">
                                    <strong>Vehicle:</strong>
                                    <span><?php echo htmlspecialchars($booking['vehicle_type']); ?></span>
                                </div>
                                <div class="info-item">
                                    <strong>Date:</strong>
                                    <span><?php echo date('d M Y', strtotime($booking['date'])); ?></span>
                                </div>
                                <div class="info-item">
                                    <strong>Time:</strong>
                                    <span><?php echo date('h:i A', strtotime($booking['time'])); ?></span>
                                </div>
                                <div class="info-item">
                                    <strong>Contact:</strong>
                                    <span><?php echo htmlspecialchars($booking['contact']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-bookings">
                <p>You haven't made any bookings yet.</p>
                <a href="search_transport.php" class="search-btn">Search Transports</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

<?php include 'footer.php'; ?>
