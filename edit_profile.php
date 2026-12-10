<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch current user data
$sql = "SELECT name, profile_photo FROM users WHERE user_id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $profile_photo = $user['profile_photo'];
    $update_photo = false;

    // Handle profile photo upload
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['profile_photo']['tmp_name'];
        $filename = basename($_FILES['profile_photo']['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $new_name = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $dest = 'images/profiles/' . $new_name;
            if (move_uploaded_file($tmp_name, $dest)) {
                $profile_photo = $new_name;
                $update_photo = true;
            } else {
                $error = 'Failed to upload photo.';
            }
        } else {
            $error = 'Invalid file type for photo.';
        }
    }

    // Handle password change
    $password_sql = '';
    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];
        if ($password === $confirm) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $password_sql = ", password = '$hashed'";
        } else {
            $error = 'Passwords do not match.';
        }
    }

    if (!$error) {
        $update_sql = "UPDATE users SET name = '$name', profile_photo = '$profile_photo' $password_sql WHERE user_id = $user_id";
        if ($conn->query($update_sql)) {
            $success = 'Profile updated successfully!';
            $_SESSION['name'] = $name;
            $_SESSION['profile_photo'] = $profile_photo;
            // Refresh user data
            $user['name'] = $name;
            $user['profile_photo'] = $profile_photo;
        } else {
            $error = 'Failed to update profile.';
        }
    }
}

include 'header.php';
?>

<link rel="stylesheet" href="edit_profile.css">
<!-- Animated background shapes for modern dynamic look -->
<div class="animated-bg-shape shape1"></div>
<div class="animated-bg-shape shape2"></div>
<div class="animated-bg-shape shape3"></div>
<div class="animated-bg-shape shape4"></div>

<div class="profile-container fade-in">
    <h2>Edit Profile</h2>
    <p class="profile-subtitle">Update your personal information and password below.</p>
    <?php if ($success): ?>
        <div class="profile-success">✔ <?php echo $success; ?></div>
    <?php elseif ($error): ?>
        <div class="profile-error">✖ <?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="edit-profile-form">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        <label>Profile Photo:</label><br>
        <img src="images/profiles/<?php echo htmlspecialchars($user['profile_photo']); ?>" alt="Profile Photo" width="80" height="80" class="profile-photo">
        <input type="file" name="profile_photo" accept="image/*">
        <label>New Password:</label>
        <input type="password" name="password" placeholder="Leave blank to keep current">
        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" placeholder="Confirm new password">
        <button type="submit" class="edit-profile-btn">Save Changes</button>
    </form>
</div>

<?php include 'footer.php'; ?> 