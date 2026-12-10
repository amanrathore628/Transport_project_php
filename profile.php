<?php
// Start session and check user login
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'db_connect.php';

// Fetch user info
$user_id = $_SESSION['user_id'];
$sql = "SELECT name, profile_photo FROM users WHERE user_id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<?php include 'header.php'; ?>
<link rel="stylesheet" href="profile.css">

<div class="profile-container">
    <img src="images/profiles/<?php echo !empty($user['profile_photo']) ? htmlspecialchars($user['profile_photo']) : 'default.png'; ?>" alt="Profile Photo" width="100" height="100" class="profile-photo">
    <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h2>
    <p>This is your profile page. You can update your info in future features.</p>
    <a href="edit_profile.php" class="edit-profile-btn">Edit Profile</a>
</div>

<?php include 'footer.php'; ?>
