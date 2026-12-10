<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db_connect.php';
$user_id = $_SESSION['user_id'];

$sql = "SELECT profile_photo FROM users WHERE user_id = $user_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $profile_photo = $row['profile_photo'];
} else {
    $profile_photo = "default.png";
}
?>

<div style="display: flex; align-items: center; gap: 10px;">
    <img src="images/profiles/<?php echo $profile_photo; ?>" alt="Profile" width="50" height="50" style="border-radius: 50%;">
    <strong>Welcome, <?php echo $_SESSION['name']; ?></strong>
</div>

<a href="add_transport.php">Add Transport</a> | 
<a href="search_transport.php">Search Transport</a> | 
<a href="logout.php">Logout</a>
