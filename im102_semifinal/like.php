<?php
session_start();
require_once 'auth.php';
require_once 'config.php';

requireLogin();

$conn = getDbConnection();
$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id']);

// Check if already liked
$check = $conn->prepare("SELECT * FROM likes WHERE user_id=? AND post_id=?");
$check->bind_param("ii", $user_id, $post_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // Unlike
    $stmt = $conn->prepare("DELETE FROM likes WHERE user_id=? AND post_id=?");
} else {
    // Like
    $stmt = $conn->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
}

$stmt->bind_param("ii", $user_id, $post_id);
$stmt->execute();

$conn->close();
header("Location: post.php");
exit();
?>