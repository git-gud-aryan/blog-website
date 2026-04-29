<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user'])) {
  echo "Login required";
  exit;
}

$id = $_GET['id'];
$username = $_SESSION['user'];

// check if already liked
$check = $conn->query("SELECT * FROM likes WHERE post_id=$id AND username='$username'");

if($check->num_rows == 0) {

  // insert into likes table
  $conn->query("INSERT INTO likes (post_id, username) VALUES ($id, '$username')");

  // increase count
  $conn->query("UPDATE posts SET likes = likes + 1 WHERE id=$id");
}

header("Location: post.php?id=$id");
?>