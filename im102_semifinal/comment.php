<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['post_id']) || empty($_POST['comment'])) {
    header("Location: post.php");
    exit;
}

$conn = getDbConnection();

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id']);
$content = $_POST['comment']; // user input

$stmt = $conn->prepare("INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $user_id, $post_id, $content);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: post.php");
exit;
?>