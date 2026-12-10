<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing database connection...<br>";

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "transport_db";

echo "Attempting to connect to database...<br>";
echo "Server: $servername<br>";
echo "Database: $dbname<br>";

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "<br>Database connection successful!<br>";
    
    // Test if we can query the database
    $result = $conn->query("SELECT DATABASE()");
    if ($result) {
        $row = $result->fetch_row();
        echo "Connected to database: " . $row[0] . "<br>";
    }
    
    // List all tables
    echo "<br>Checking tables in database:<br>";
    $result = $conn->query("SHOW TABLES");
    if ($result) {
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_row()) {
                echo "Table: " . $row[0] . "<br>";
            }
        } else {
            echo "No tables found in database<br>";
        }
    }
    
} catch (Exception $e) {
    echo "<br>Error: " . $e->getMessage() . "<br>";
    
    // Additional error information
    echo "<br>PHP Version: " . phpversion() . "<br>";
    echo "MySQL Extension Loaded: " . (extension_loaded('mysqli') ? 'Yes' : 'No') . "<br>";
    
    // Check if MySQL service is running
    $connection = @fsockopen('localhost', 3306);
    if (is_resource($connection)) {
        echo "MySQL service is running on port 3306<br>";
        fclose($connection);
    } else {
        echo "MySQL service is not running on port 3306<br>";
    }
}
?> 