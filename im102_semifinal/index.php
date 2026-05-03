<?php
session_start();
require_once 'auth.php';
require_once 'config.php';

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <h1></h1>
    <div class="navbar-links">
        <?php if ($isLoggedIn): ?>
            <span>Welcome, <?php echo htmlspecialchars($username); ?>!</span>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<!-- Home Content -->
<div class="home-container">
    <?php if ($isLoggedIn): ?>
        <div class="welcome-message">
            <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
            
        </div>
    <?php else: ?>
        <div class="hero-section">
            <h2>Welcome to Our Social Media Platform</h2>

            <div class="cta-buttons">
                <a href="register.php" class="cta-button cta-primary">Get Started</a>
                <a href="login.php" class="cta-button cta-secondary">Sign In</a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Features Section -->
    <div class="features">
        <div class="feature-card">
            <h3> Share Posts</h3>
            <p>Create and share your thoughts, photos, and ideas with our community.</p>
        </div>
        <div class="feature-card">
            <h3> Interact</h3>
            <p>Like and comment on posts from other users to show your support.</p>
        </div>
        <div class="feature-card">
            <h3> Connect</h3>
            <p>View profiles and connect with users who share your interests.</p>
        </div>
    </div>

    <?php if ($isLoggedIn): ?>
        <div class="cta-buttons">
            <a href="create_post.php" class="cta-button cta-primary">Create a Post</a>
            <a href="post.php" class="cta-button cta-secondary">View All Posts</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>