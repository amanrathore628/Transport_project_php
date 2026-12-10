<?php
session_start();

// If user is already logged in, redirect to appropriate page
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: analyse.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

include 'header.php';
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Transport Project</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link to external CSS and JS -->
    <link rel="stylesheet" href="login.css">
    <script src="animation.js" defer></script>
</head> 
<body style="overflow:hidden;">

<!-- SVG LANDSCAPE BACKGROUND WITH HILLS, SUN, CLOUDS -->
<div class="svg-bg">
  <svg width="100vw" height="100vh" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="landscape-svg" preserveAspectRatio="none">
    <!-- Sky background -->
    <rect x="0" y="0" width="100" height="100" fill="#aee9f7"/>
    <!-- Sun -->
    <circle cx="85" cy="18" r="6" fill="#FFD166"/>
    <!-- Clouds -->
    <ellipse cx="15" cy="13" rx="7" ry="2.5" fill="#fff" opacity="0.8"/>
    <ellipse cx="22" cy="9" rx="4" ry="1.7" fill="#fff" opacity="0.7"/>
    <ellipse cx="75" cy="10" rx="6" ry="2.2" fill="#fff" opacity="0.8"/>
    <ellipse cx="82" cy="16" rx="3.5" ry="1.2" fill="#fff" opacity="0.6"/>
    <!-- Left hill -->
    <ellipse cx="15" cy="75" rx="18" ry="7" fill="#7ed957"/>
    <!-- Right hill -->
    <ellipse cx="85" cy="75" rx="18" ry="7" fill="#7ed957"/>
    <!-- Center hill -->
    <ellipse cx="50" cy="85" rx="25" ry="6" fill="#b6e388"/>
    <!-- Top road (at y=9) -->
    <rect x="0" y="9" width="100" height="7" fill="#2e2e2e"/>
    <line x1="0" y1="12.5" x2="100" y2="12.5" stroke="#fff" stroke-width="0.7" stroke-dasharray="2 2" opacity="0.8"/>
    <!-- Bottom road (at y=76) -->
    <rect x="0" y="76" width="100" height="7" fill="#2e2e2e"/>
    <line x1="0" y1="79.5" x2="100" y2="79.5" stroke="#fff" stroke-width="0.7" stroke-dasharray="2 2" opacity="0.8"/>
  </svg>
  <!-- Trees at both ends of each road (no lights) -->
  <!-- Top road -->
  <img src="images/tree.png" class="svg-obj" style="left: 7vw; top: 0vh;" alt="Tree">
  <img src="images/tree.png" class="svg-obj" style="right: 7vw; top: 0vh; position: absolute;" alt="Tree">
  <!-- Bottom road -->
  <img src="images/tree.png" class="svg-obj" style="left: 7vw; top: 66vh;" alt="Tree">
  <img src="images/tree.png" class="svg-obj" style="right: 7vw; top: 66vh; position: absolute;" alt="Tree">
  <!-- Animated vehicles, 2 per road, staggered, start off-screen -->
  <!-- Top road -->
  <img src="images/car.png" class="svg-vehicle road-top" style="animation-delay:0s;" alt="Car">
  <img src="images/mini-truck.png" class="svg-vehicle road-top" style="animation-delay:5s;" alt="Mini Truck">
  <img src="images/tuk-tuk.png" class="svg-vehicle road-top" style="animation-delay:10s;" alt="Tuk Tuk">
  <img src="images/cash-on-delivery.png" class="svg-vehicle road-top" style="animation-delay:15s;" alt="Cash on Delivery">
  <!-- Bottom road -->
  <img src="images/b-truck.png" class="svg-vehicle road-bottom" style="animation-delay:1s;" alt="Big Truck">
  <img src="images/truck.png" class="svg-vehicle road-bottom" style="animation-delay:6s;" alt="Truck">
  <img src="images/delivery.png" class="svg-vehicle road-bottom" style="animation-delay:11s;" alt="Delivery">
  <img src="images/sport-car.png" class="svg-vehicle road-bottom" style="animation-delay:18s;" alt="Sport Car">
</div>

<!-- LOGIN SECTION -->
<div class="login-container">
    <h2>Login to Transport Services</h2>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message">
            <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>
    <form action="process_login.php" method="POST" class="login-form">
        <input type="email" name="username" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
</div>

</body>
<?php include 'footer.php'; ?>
</html>
