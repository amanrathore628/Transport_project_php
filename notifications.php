<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle sending new notification
$notification_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_notification'])) {
    $receiver_id = $_POST['receiver_id'];
    $booking_id = isset($_POST['booking_id']) ? $_POST['booking_id'] : null;
    $message = $_POST['message'];
    
    $stmt = $conn->prepare("INSERT INTO notifications (sender_id, receiver_id, booking_id, message) VALUES (?, ?, ?, ?)");
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("iiis", $user_id, $receiver_id, $booking_id, $message);
    if ($stmt->execute()) {
        $notification_sent = true;
    }
}

// Get user's notifications (LEFT JOIN transports for city info)
$query = "
    SELECT n.*, u.name as sender_name, t.from_city, t.to_city
    FROM notifications n
    JOIN users u ON n.sender_id = u.user_id
    JOIN bookings b ON n.booking_id = b.id
    LEFT JOIN transports t ON b.transport_id = t.id
    WHERE n.receiver_id = ?
    ORDER BY n.created_at DESC
";
$stmt = $conn->prepare($query);
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error . "<br>SQL: " . htmlspecialchars($query));
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notifications = $stmt->get_result();

// Mark notifications as read
if (isset($_GET['mark_read'])) {
    $notification_id = $_GET['mark_read'];
    $stmt = $conn->prepare("UPDATE notifications SET status = 'read' WHERE id = ? AND receiver_id = ?");
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("ii", $notification_id, $user_id);
    $stmt->execute();
}

// Get all active bookings with valid transports
$query = "
    SELECT b.id, b.user_id as booking_user_id, t.user_id as transport_owner_id, t.from_city, t.to_city
    FROM bookings b
    INNER JOIN transports t ON b.transport_id = t.id
    WHERE b.status IN ('confirmed', 'in_progress')
";
$result = $conn->query($query);
$dropdown_bookings = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Only include if current user is booker or transport owner, and the other user is not self
        if ($row['booking_user_id'] == $user_id && $row['transport_owner_id'] != $user_id) {
            $dropdown_bookings[] = [
                'id' => $row['id'],
                'from_city' => $row['from_city'],
                'to_city' => $row['to_city'],
                'other_user_id' => $row['transport_owner_id'],
                'other_user_name' => getUserName($conn, $row['transport_owner_id'])
            ];
        } elseif ($row['transport_owner_id'] == $user_id && $row['booking_user_id'] != $user_id) {
            $dropdown_bookings[] = [
                'id' => $row['id'],
                'from_city' => $row['from_city'],
                'to_city' => $row['to_city'],
                'other_user_id' => $row['booking_user_id'],
                'other_user_name' => getUserName($conn, $row['booking_user_id'])
            ];
        }
    }
}

// Get all users for admin notification dropdown
$all_users = [];
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $res = $conn->query("SELECT user_id, name FROM users WHERE user_id != $user_id");
    while ($row = $res->fetch_assoc()) {
        $all_users[] = $row;
    }
}

function getUserName($conn, $uid) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE user_id = ? LIMIT 1");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $stmt->bind_result($name);
    $stmt->fetch();
    $stmt->close();
    return $name ? $name : 'Unknown';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Transport System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="notifications.css">
</head>
<body>
<!-- Animated background shapes for modern dynamic look -->
<div class="animated-bg-shape shape1"></div>
<div class="animated-bg-shape shape2"></div>
<div class="animated-bg-shape shape3"></div>
<div class="animated-bg-shape shape4"></div>

    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Notifications</h1>
        
        <!-- Send Notification Form -->
        <div class="notification-form">
            <h2>Send New Notification</h2>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <form method="POST" action="">
                    <select name="receiver_id" required>
                        <option value="">Select User</option>
                        <?php foreach ($all_users as $user): ?>
                            <option value="<?php echo $user['user_id']; ?>"><?php echo htmlspecialchars($user['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="message" placeholder="Type your message..." required>
                    <button type="submit" name="send_notification">Send Notification</button>
                </form>
            <?php elseif (count($dropdown_bookings) > 0): ?>
                <form method="POST" action="">
                    <select name="booking_id" required>
                        <option value="">Select Booking</option>
                        <?php foreach ($dropdown_bookings as $booking): ?>
                            <option value="<?php echo $booking['id']; ?>" data-receiver-id="<?php echo $booking['other_user_id']; ?>">
                                Booking #<?php echo $booking['id']; ?> - 
                                <?php echo htmlspecialchars($booking['from_city']); ?> to <?php echo htmlspecialchars($booking['to_city']); ?> 
                                (<?php echo htmlspecialchars($booking['other_user_name']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="receiver_id" id="receiver_id">
                    <select name="message" required>
                        <option value="">Select Message Template</option>
                        <option value="I'm on my way to pickup the delivery item.">I'm on my way to pickup the delivery item.</option>
                        <option value="I'm running late. I'll be there in 30 minutes.">I'm running late. I'll be there in 30 minutes.</option>
                        <option value="I've arrived at the pickup location.">I've arrived at the pickup location.</option>
                        <option value="I've started the delivery.">I've started the delivery.</option>
                        <option value="I'm near the delivery location.">I'm near the delivery location.</option>
                        <option value="Delivery completed successfully.">Delivery completed successfully.</option>
                    </select>
                    <textarea name="custom_message" placeholder="Or type your own message..."></textarea>
                    <button type="submit" name="send_notification">Send Notification</button>
                </form>
            <?php else: ?>
                <p style="color: #c00; font-weight: bold;">No valid bookings found for notifications. Please make sure you have a booking with a valid transport.</p>
            <?php endif; ?>
        </div>

        <!-- Notifications List -->
        <div class="notifications-list">
            <h2>Your Notifications</h2>
            <?php if ($notifications && $notifications->num_rows > 0): ?>
                <?php while ($notification = $notifications->fetch_assoc()): ?>
                    <div class="notification-card <?php echo $notification['status']; ?>">
                        <div class="notification-icon">
                            <img src="images/bell.png" alt="Notification">
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">
                                <?php echo htmlspecialchars($notification['sender_name']); ?>
                            </div>
                            <div class="notification-message">
                                <?php echo htmlspecialchars($notification['message']); ?>
                            </div>
                            <div class="notification-meta">
                                <?php echo date('M d, Y H:i', strtotime($notification['created_at'])); ?>
                                <?php if ($notification['from_city'] && $notification['to_city']): ?>
                                    &bull; <?php echo htmlspecialchars($notification['from_city']); ?> to <?php echo htmlspecialchars($notification['to_city']); ?>
                                <?php endif; ?>
                                &bull; Booking #<?php echo $notification['booking_id']; ?>
                            </div>
                            <?php if ($notification['status'] === 'unread'): ?>
                                <a href="?mark_read=<?php echo $notification['id']; ?>" class="mark-read-btn">Mark as Read</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-notifications">No notifications yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Update receiver_id when booking is selected
        document.querySelector('select[name="booking_id"]').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const receiverId = selectedOption.getAttribute('data-receiver-id');
            document.getElementById('receiver_id').value = receiverId;
        });

        // Handle custom message
        document.querySelector('select[name="message"]').addEventListener('change', function() {
            const customMessage = document.querySelector('textarea[name="custom_message"]');
            if (this.value) {
                customMessage.value = this.value;
            }
        });
    </script>

    <?php if ($notification_sent): ?>
    <script>alert('Notification sent successfully!');</script>
    <?php endif; ?>
</body>
</html> 