<?php
include 'header.php';
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch values from form
    $from_city = $_POST['from_city'];
    $to_city = $_POST['to_city'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $vehicle_type = $_POST['vehicle_type'];
    $contact = $_POST['contact'];
    $end_date = $_POST['end_date'] ?? null;
    $money = $_POST['money'];
    $pickup_lat = $_POST['pickup_lat'];
    $pickup_lng = $_POST['pickup_lng'];

    // Get user ID and role from session
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'] ?? 'user';

    if ($user_role === 'admin') {
        // Admin can directly add transport
        $sql = "INSERT INTO transports (from_city, to_city, date, time, vehicle_type, contact, user_id, end_date, money, status, pickup_lat, pickup_lng)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssisdd", $from_city, $to_city, $date, $time, $vehicle_type, $contact, $user_id, $end_date, $money, $pickup_lat, $pickup_lng);
        
        if (!$stmt) {
            echo "<p style='color: red;'>SQL Error: " . $conn->error . "</p>";
            exit;
        }
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>Transport added successfully!</p>";
        } else {
            echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
        }
    } else {
        // Regular users can only submit requests
        $sql = "INSERT INTO transport_requests (user_id, from_city, to_city, date, time, vehicle_type, contact, money, pickup_lat, pickup_lng)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssssdss", $user_id, $from_city, $to_city, $date, $time, $vehicle_type, $contact, $money, $pickup_lat, $pickup_lng);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>Transport request submitted successfully! Please wait for admin approval.</p>";
        } else {
            echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
        }
    }
}
?>

<head>
    <link rel="stylesheet" href="add_transport.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
</head>

<!-- SVG landscape background (no roads, no vehicles) -->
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
  </svg>
  <!-- Trees at both ends of each hill -->
  <img src="images/tree.png" class="svg-obj" style="left: 7vw; top: 66vh;" alt="Tree">
  <img src="images/tree.png" class="svg-obj" style="right: 7vw; top: 66vh; position: absolute;" alt="Tree">
</div>

<!-- Transport Form UI -->
<div class="form-container" style="max-width: 500px; margin: 30px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); position: relative; z-index: 2;">
    <h2 style="color: orange; text-align:center;">
        <?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 'Add New Transport' : 'Request New Transport'; ?>
    </h2>
    <form method="POST">
        <label>From City:</label>
        <select name="from_city" required>
            <option value="">-- Select City --</option>
            <!-- Add full city list here -->
            <option value="Mandsaur">Mandsaur</option>
            <option value="Indore">Indore</option>
            <option value="Bhopal">Bhopal</option>
            <option value="Jabalpur">Jabalpur</option>
            <option value="Gwalior">Gwalior</option>
            <option value="Ujjain">Ujjain</option>
            <option value="Sagar">Sagar</option>
            <option value="Satna">Satna</option>
            <option value="Ratlam">Ratlam</option>
            <option value="Chhindwara">Chhindwara</option>
            <option value="Mumbai">Mumbai</option>
            <option value="Delhi">Delhi</option>
            <option value="Bengaluru">Bengaluru</option>
            <option value="Kolkata">Kolkata</option>
            <option value="Chennai">Chennai</option>
            <option value="Hyderabad">Hyderabad</option>
            <option value="Pune">Pune</option>
            <option value="Jaipur">Jaipur</option>
            <option value="Ahmedabad">Ahmedabad</option>
            <option value="Varanasi">Varanasi</option>
        </select>

        <label>To City:</label>
        <select name="to_city" required>
            <option value="">-- Select City --</option>
            <!-- Add full city list here -->
            <option value="Mandsaur">Mandsaur</option>
            <option value="Indore">Indore</option>
            <option value="Bhopal">Bhopal</option>
            <option value="Jabalpur">Jabalpur</option>
            <option value="Gwalior">Gwalior</option>
            <option value="Ujjain">Ujjain</option>
            <option value="Sagar">Sagar</option>
            <option value="Satna">Satna</option>
            <option value="Ratlam">Ratlam</option>
            <option value="Chhindwara">Chhindwara</option>
            <option value="Mumbai">Mumbai</option>
            <option value="Delhi">Delhi</option>
            <option value="Bengaluru">Bengaluru</option>
            <option value="Kolkata">Kolkata</option>
            <option value="Chennai">Chennai</option>
            <option value="Hyderabad">Hyderabad</option>
            <option value="Pune">Pune</option>
            <option value="Jaipur">Jaipur</option>
            <option value="Ahmedabad">Ahmedabad</option>
            <option value="Varanasi">Varanasi</option>
        </select>

        <label>Start Date:</label>
        <input type="date" name="date" required>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <label>End Date:</label>
        <input type="date" name="end_date" required>
        <?php endif; ?>

        <label>Time:</label>
        <input type="time" name="time" required>

        <label>Vehicle Type:</label>
        <select name="vehicle_type" required>
            <option value="">-- Select Vehicle --</option>
            <option value="Truck">Truck</option>
            <option value="Mini Truck">Mini Truck</option>
            <option value="Van">Van</option>
            <option value="Tempo">Tempo</option>
            <option value="Bike">Bike</option>
            <option value="Car">Car</option>
        </select>

        <label>Contact Number:</label>
        <input type="text" name="contact" placeholder="Enter your contact number" required>

        <label>Money (in ₹):</label>
        <input type="number" name="money" min="0" step="0.01" placeholder="Enter amount in INR" required>

        <label>Pickup Point (Select on Map):</label>
        <div id="map" style="height: 300px; width: 100%; margin-bottom: 15px;"></div>
        <input type="hidden" id="pickup_lat" name="pickup_lat">
        <input type="hidden" id="pickup_lng" name="pickup_lng">

        <button type="submit" style="background: orange; color: white; padding: 10px; border: none; cursor: pointer;">
            <?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 'Add Transport' : 'Submit Request'; ?>
        </button>
    </form>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
  var map = L.map('map').setView([23.2599, 77.4126], 6); // Centered on Madhya Pradesh
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
  }).addTo(map);
  var marker;
  map.on('click', function(e) {
    var lat = e.latlng.lat;
    var lng = e.latlng.lng;
    if (marker) {
      marker.setLatLng(e.latlng);
    } else {
      marker = L.marker(e.latlng).addTo(map);
    }
    document.getElementById('pickup_lat').value = lat;
    document.getElementById('pickup_lng').value = lng;
  });
</script>
