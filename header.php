<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

$profile_photo = 'default.png';
$user_name = '';
$user_role = '';

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    // Always fetch role from session if set, else from DB
    if (isset($_SESSION['role'])) {
        $user_role = $_SESSION['role'];
    } else {
        $res = $conn->query("SELECT name, profile_photo, role FROM users WHERE user_id = $uid");
        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $user_name = htmlspecialchars($row['name']);
            $profile_photo = !empty($row['profile_photo']) ? $row['profile_photo'] : 'default.png';
            $user_role = $row['role'] ?? 'user';
            $_SESSION['role'] = $user_role; // set in session for future
        }
    }
    // Always fetch name and photo for display
    if (empty($user_name) || $profile_photo === 'default.png') {
        $res = $conn->query("SELECT name, profile_photo FROM users WHERE user_id = $uid");
        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $user_name = htmlspecialchars($row['name']);
            $profile_photo = !empty($row['profile_photo']) ? $row['profile_photo'] : 'default.png';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="header.css">
</head>
<body>
    <header class="site-header">
        <div class="header-container">
            <div class="logo">
                <h1><a href="index.php">Transport Services</a></h1>
            </div>

            <nav class="navbar">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="search_transport.php">Search Transport</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="add_transport.php">Add Transport</a></li>
                        <li><a href="my_bookings.php">My Bookings</a></li>
                        <?php if ($user_role === 'admin'): ?>
                            <li><a href="analyse.php">Analysis</a></li>
                            <li><a href="manage_requests.php">Manage Requests</a></li>
                        <?php endif; ?>
                        <li><a href="notifications.php" class="notification-link">
                            Notifications
                            <?php
                            // Get unread notifications count
                            $stmt = $conn->prepare("SELECT COUNT(*) as unread FROM notifications WHERE receiver_id = ? AND status = 'unread'");
                            $stmt->bind_param("i", $_SESSION['user_id']);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $unread = $result->fetch_assoc()['unread'];
                            if ($unread > 0):
                            ?>
                            <span class="notification-badge"><?php echo $unread; ?></span>
                            <?php endif; ?>
                        </a></li>
                    <?php endif; ?>
                </ul>
            </nav>

            <div class="search-bar">
                <form action="search_transport.php" method="GET">
                    <input type="text" name="search" placeholder="Search transports...">
                    <button type="submit">Search</button>
                </form>
            </div>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="profile-section">
                    <span class="profile-name"><?php echo htmlspecialchars($user_name); ?></span>
                    <div class="profile-dropdown">
                        <img src="images/profiles/<?php echo htmlspecialchars($profile_photo); ?>" 
                             alt="Profile" 
                             class="profile-img">
                        <div class="dropdown-content">
                            <a href="profile.php">Profile</a>
                            <a href="my_bookings.php">My Bookings</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php" class="login-btn">Login</a>
                    <a href="register.php" class="register-btn">Register</a>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.querySelector('.menu-toggle');
        const navbar     = document.querySelector('.navbar');
        menuToggle.addEventListener('click', () => {
            navbar.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });
    });
    </script>
</body>
</html>
