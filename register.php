<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $profile_photo = $_POST['profile_photo']; // Get selected photo

    $sql = "INSERT INTO users (name, email, password, profile_photo) 
            VALUES ('$name', '$email', '$password', '$profile_photo')";

    if ($conn->query($sql) === TRUE) {
        header("Location: login.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<?php include 'header.php'; ?>
<head>
    <link rel="stylesheet" href="register.css">
</head>
<body style="overflow:hidden;">
<!-- SVG LANDSCAPE BACKGROUND WITH HILLS, SUN, CLOUDS, AND LOWER, WIDER CURVED ROADS -->
<div class="svg-bg-wrapper">
  <svg class="landscape-svg" width="100%" height="100%" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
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
    <!-- Left curved road (hugging form, lower and wider) -->
    <path id="left-road" d="M 0 60 A 50 40 0 0 1 50 70" stroke="#2e2e2e" stroke-width="8" fill="none"/>
    <path d="M 0 60 A 50 40 0 0 1 50 70" stroke="#fff" stroke-width="1.8" fill="none" stroke-dasharray="5 4" opacity="0.8"/>
    <!-- Right curved road (hugging form, lower and wider) -->
    <path id="right-road" d="M 100 60 A 50 40 0 0 0 50 70" stroke="#2e2e2e" stroke-width="8" fill="none"/>
    <path d="M 100 60 A 50 40 0 0 0 50 70" stroke="#fff" stroke-width="1.8" fill="none" stroke-dasharray="5 4" opacity="0.8"/>
    
    <!-- Car on left road -->
    <image href="images/car.png" x="5" y="55" width="12" height="8" />
    <!-- Truck on right road -->
    <image href="images/truck.png" x="69" y="55" width="14" height="9" />
    <!-- Bus (new vehicle) on left road -->
    <image href="images/tuk-tuk.png" x="0" y="0" width="13" height="8" />
    <!-- Bike (new vehicle) on right road -->
    <image href="images/mini-truck.png" x="19" y="55" width="9" height="9" />
    <!-- delivery (new vehicle) on left road -->
    <image href="images/delivery.png" x="85" y="55" width="9" height="9" />
  </svg>
    <!-- Trees -->
    <img src="images/tree.png" class="svg-obj" style="left: 7vw; top: 45vh;" alt="Tree">
    <img src="images/tree.png" class="svg-obj" style="right: 7vw; top: 45vh; position: absolute;" alt="Tree">
    <img src="images/tree.png" class="svg-obj" style="left: 20vw; top: 45vh;" alt="Tree">
    <img src="images/tree.png" class="svg-obj" style="right: 20vw; top: 45vh; position: absolute;" alt="Tree">
</div>
<!-- REGISTER SECTION -->
<div class="login-container register-container">
    <h2>Register for Transport Services</h2>
    <form method="POST" class="register-form" novalidate>
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <div class="profile-photo-selection">
            <label>Select Profile Photo:</label>
            <div class="profile-photo-options">
                <?php for ($i = 1; $i <= 8; $i++) {
                    echo "<label><input type='radio' name='profile_photo' value='$i.png' required><img src='images/profiles/$i.png' alt='Photo $i'></label>";
                } ?>
            </div>
        </div>
        <button type="submit">Register</button>
    </form>
    <p class="register-link">Already have an account? <a href="login.php">Login here</a></p>
</div>
<?php include 'footer.php'; ?>
