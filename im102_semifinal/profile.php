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

/* =========================
   FETCH USER DATA
========================= */
$sql = "SELECT id, username, email, bio, profile_pic FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

/* =========================
   UPDATE EMAIL + BIO
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (empty($email)) {
        $error = "Email cannot be empty!";
    } else {

        $check_email = "SELECT id FROM users WHERE email = ? AND id != ?";
        $stmt = $conn->prepare($check_email);
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        $email_result = $stmt->get_result();

        if ($email_result->num_rows > 0) {
            $error = "Email already in use!";
        } else {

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

/* =========================
   UPLOAD PROFILE PICTURE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_pic'])) {

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {

        $file = $_FILES['profile_pic'];
        $filename = time() . "_" . basename($file['name']);
        $target_dir = "uploads/";
        $target_file = $target_dir . $filename;

        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = "Only JPG, JPEG, PNG, GIF allowed!";
        } else {

            if (move_uploaded_file($file['tmp_name'], $target_file)) {

                $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                $stmt->bind_param("si", $target_file, $user_id);
                $stmt->execute();
                $stmt->close();

                $user['profile_pic'] = $target_file;
                $success = "Profile picture updated!";
            } else {
                $error = "Upload failed!";
            }
        }
    } else {
        $error = "No file selected!";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h1></h1>
    <div class="navbar-links">
        <a href="index.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="profile-page">
    <div class="profile-container">

        <!-- PROFILE HEADER -->
        <div class="profile-header">

            <!-- PROFILE PICTURE -->
            <?php if (!empty($user['profile_pic'])): ?>
                <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>"
                     class="profile-picture">
            <?php else: ?>
                <div style="width:150px;height:150px;border-radius:50%;background:#ddd;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;border:4px solid #667eea;">
                    <span style="color:#999;font-size:14px;">No Picture</span>
                </div>
            <?php endif; ?>

            <!-- UPLOAD PICTURE -->
            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="profile_pic" required>
                <button type="submit" name="upload_pic" class="btn-save">Upload Picture</button>
            </form>

            <!-- USER INFO -->
            <h2><?php echo htmlspecialchars($username); ?></h2>

            <p style="color:#666; margin-top:5px;">
                @<?php echo htmlspecialchars($username); ?>
            </p>

            <!-- BIO UNDER NAME -->
            <p style="margin-top:10px; color:#444; font-style:italic;">
                <?php echo !empty($user['bio']) ? htmlspecialchars($user['bio']) : 'No bio yet.'; ?>
            </p>

        </div>

        <!-- SUCCESS / ERROR -->
        <?php if (!empty($success)): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- UPDATE FORM -->
        <form method="POST">

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="form-group">
                <label>Bio:</label>
                <textarea name="bio"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
            </div>

            <div class="button-group">
                <button type="submit" name="update_profile" class="btn-save">Save Changes</button>
                <a href="index.php" class="btn-back">Back to Home</a>
            </div>

        </form>

    </div>
</div>

</body>
</html>