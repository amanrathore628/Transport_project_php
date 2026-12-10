<?php
include 'db_connect.php';

echo "<h2>Users Table Analysis</h2>";

// Check table structure
echo "<h3>Table Structure:</h3>";
$result = $conn->query("DESCRIBE users");
if ($result) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Check user data
echo "<h3>User Data:</h3>";
$result = $conn->query("SELECT user_id, name, email, role, profile_photo FROM users");
if ($result) {
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Profile Photo</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['user_id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['role'] . "</td>";
            echo "<td>" . $row['profile_photo'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No users found in the database";
    }
}

// Test login query
echo "<h3>Testing Login Query:</h3>";
if (isset($_GET['email'])) {
    $email = mysqli_real_escape_string($conn, $_GET['email']);
    $sql = "SELECT user_id, name, email, password, profile_photo FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    echo "Query: " . $sql . "<br>";
    if ($result) {
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            echo "User found:<br>";
            echo "ID: " . $user['user_id'] . "<br>";
            echo "Name: " . $user['name'] . "<br>";
            echo "Email: " . $user['email'] . "<br>";
            echo "Profile Photo: " . $user['profile_photo'] . "<br>";
            $_SESSION['user_id'] = $user['user_id'];
        } else {
            echo "No user found with email: " . $email;
        }
    } else {
        echo "Query error: " . $conn->error;
    }
}

// Form to test specific email
echo "<h3>Test Specific Email:</h3>";
echo "<form method='GET'>";
echo "<input type='email' name='email' placeholder='Enter email to test'>";
echo "<input type='submit' value='Test'>";
echo "</form>";

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $res = $conn->query("SELECT name, profile_photo, role FROM users WHERE user_id = $uid");
    if ($res && $row = $res->fetch_assoc()) {
        $user_name = htmlspecialchars($row['name']);
        $profile_photo = !empty($row['profile_photo']) ? $row['profile_photo'] : 'default.png';
        $user_role = $row['role'] ?? 'user';
        // Debug output
        error_log('Header user_name: ' . $user_name);
        error_log('Header profile_photo: ' . $profile_photo);
    }
}
?> 