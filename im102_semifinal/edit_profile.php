<?php
session_start();
require_once 'config.php';
require_once 'auth.php';

requireLogin();

$conn = getDbConnection();
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$error = "";
$success = "";

// Fetch current user profile
$sql = "SELECT id, username, email, bio FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (empty($email)) {
        $error = "Email cannot be empty!";
    } else {
        // Check if email already exists (for other users)
        $check_email = "SELECT id FROM users WHERE email = ? AND id != ?";
        $stmt = $conn->prepare($check_email);
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        $email_result = $stmt->get_result();

        if ($email_result->num_rows > 0) {
            $error = "Email already in use!";
        } else {
            // Update profile
            $update_sql = "UPDATE users SET email = ?, bio = ? WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("ssi", $email, $bio, $user_id);

            if ($stmt->execute()) {
                $success = "Profile updated successfully!";
                $user['email'] = $email;
                $user['bio'] = $bio;
            } else {
                $error = "Failed to update profile!";
            }
            $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h1>Social Media</h1>
    <div class="navbar-links">
        <span>Welcome, <?php echo htmlspecialchars($username); ?>!</span>
        <a href="index.php">Home</a>
        <a href="post.php">Posts</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="profile-page">
    <div class="profile-container">
        <h2>Edit Profile</h2>

        <?php if (!empty($success)): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                <small style="color: #999;">Username cannot be changed</small>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="form-group">
                <label>Bio:</label>
                <textarea name="bio" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-save">Save Changes</button>
                <a href="profile.php" class="btn-back">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>