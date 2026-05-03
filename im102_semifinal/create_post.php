<?php
session_start();
require_once 'auth.php';
require_once 'config.php';

requireLogin();

$conn = getDbConnection();
$user_id = $_SESSION['user_id'];

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content'] ?? '');

    if (empty($content)) {
        $errors[] = "Post content cannot be empty.";
    } elseif (strlen($content) > 500) {
        $errors[] = "Post content cannot exceed 500 characters.";
    } else {
        // Insert post
        $stmt = $conn->prepare("INSERT INTO posts (user_id, content, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $user_id, $content);
        if ($stmt->execute()) {
            $success = "Post created successfully!";
            header("Location: post.php");
            exit();
        } else {
            $errors[] = "Failed to create post.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <h1>Social Media</h1>
    <div class="navbar-links">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
        <a href="index.php">Home</a>
        <a href="post.php">Posts</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <h2>Create a New Post</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success">
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="content">Post Content (max 500 characters):</label>
            <textarea id="content" name="content" maxlength="500" rows="5" required></textarea>
            <small id="char-count">0 / 500</small>
        </div>
        <button type="submit" class="btn">Create Post</button>
    </form>
</div>

<script>
const textarea = document.getElementById('content');
const charCount = document.getElementById('char-count');

textarea.addEventListener('input', function() {
    const count = this.value.length;
    charCount.textContent = count + ' / 500';
});
</script>

</body>
</html>