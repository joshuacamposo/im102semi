<?php
session_start();
require_once 'auth.php';
require_once 'config.php';

requireLogin();

$conn = getDbConnection();
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts - Social Media Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h1>Social Media</h1>
    <div class="navbar-links">
        <span>Welcome, <?php echo htmlspecialchars($username); ?>!</span>
        <a href="index.php">Home</a>
        <a href="create_post.php">Create Post</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <h2>All Posts</h2>

    <div class="posts-section">
        <?php
        $query = "
        SELECT posts.id, posts.user_id, posts.content, posts.created_at, users.username,
        (SELECT COUNT(*) FROM likes WHERE post_id = posts.id) AS like_count,
        (SELECT COUNT(*) FROM likes WHERE post_id = posts.id AND user_id = ?) AS user_liked
        FROM posts
        JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
        ";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            while ($post = $result->fetch_assoc()) {

                echo '<div class="post">';
                echo '<h4>' . htmlspecialchars($post['username']) . '</h4>';
                echo '<p>' . nl2br(htmlspecialchars($post['content'])) . '</p>';
                echo '<small>' . htmlspecialchars($post['created_at']) . '</small>';

                $like_text = $post['user_liked'] > 0 ? 'Unlike' : 'Like';

                echo '<div class="post-actions">';

                // LIKE
                echo '<form method="POST" action="like.php" class="post-action">';
                echo '<input type="hidden" name="post_id" value="' . $post['id'] . '">';
                echo '<button type="submit">' . $like_text . ' (' . $post['like_count'] . ')</button>';
                echo '</form>';

                // COMMENT
                echo '<form method="POST" action="comment.php" class="post-action">';
                echo '<input type="hidden" name="post_id" value="' . $post['id'] . '">';
                echo '<input type="text" name="comment" placeholder="Write a comment..." required>';
                echo '<button type="submit">Comment</button>';
                echo '</form>';

                echo '</div>';

                // 🗑️ DELETE BUTTON (ONLY OWNER)
                if ($post['user_id'] == $user_id) {
                    echo '<form method="POST" action="delete_post.php" onsubmit="return confirm(\'Delete this post?\');">';
                    echo '<input type="hidden" name="post_id" value="' . $post['id'] . '">';
                    echo '<button type="submit" style="background:red;color:white;margin-top:10px;">Delete</button>';
                    echo '</form>';
                }

                // COMMENTS
                $commentStmt = $conn->prepare("
                    SELECT comments.content AS comment, users.username
                    FROM comments
                    JOIN users ON comments.user_id = users.id
                    WHERE comments.post_id = ?
                    ORDER BY comments.created_at ASC
                ");

                $commentStmt->bind_param("i", $post['id']);
                $commentStmt->execute();
                $comment_result = $commentStmt->get_result();
                $commentStmt->close();

                if ($comment_result && $comment_result->num_rows > 0) {
                    echo '<div class="comments">';
                    while ($comment = $comment_result->fetch_assoc()) {
                        echo '<p><strong>' . htmlspecialchars($comment['username']) . ':</strong> '
                            . htmlspecialchars($comment['comment']) . '</p>';
                    }
                    echo '</div>';
                }

                echo '</div>';
            }
        } else {
            echo '<p>No posts yet. <a href="create_post.php">Create the first post!</a></p>';
        }

        $stmt->close();
        $conn->close();
        ?>
    </div>
</div>

</body>
</html>