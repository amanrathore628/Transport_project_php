<?php
include 'db_connect.php';

// Check if users table exists
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows == 0) {
    echo "Users table does not exist! Creating it now...<br>";
    
    // Create users table
    $sql = "CREATE TABLE users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        profile_photo VARCHAR(100) DEFAULT 'default.png',
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Users table created successfully<br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }
} else {
    echo "Users table exists<br>";
}

// Show table structure
$result = $conn->query("DESCRIBE users");
echo "<br>Table Structure:<br>";
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "<br>";
}

// Show all users
$result = $conn->query("SELECT user_id, name, email, role FROM users");
echo "<br>Current Users:<br>";
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['user_id'] . ", Name: " . $row['name'] . ", Email: " . $row['email'] . ", Role: " . $row['role'] . "<br>";
    }
} else {
    echo "No users found in the database<br>";
}
?> 