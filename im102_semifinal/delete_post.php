<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['post_id'])) {
    header("Location: post.php");
    exit;
}

$conn = getDbConnection();

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id']);

// 🔒 Check ownership
$stmt = $conn->prepare("SELECT user_id FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if ($post && $post['user_id'] == $user_id) {

    // delete comments first
    $delComments = $conn->prepare("DELETE FROM comments WHERE post_id = ?");
    $delComments->bind_param("i", $post_id);
    $delComments->execute();

    // delete likes
    $delLikes = $conn->prepare("DELETE FROM likes WHERE post_id = ?");
    $delLikes->bind_param("i", $post_id);
    $delLikes->execute();

    // delete post
    $delPost = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $delPost->bind_param("i", $post_id);
    $delPost->execute();
}

header("Location: post.php");
exit;