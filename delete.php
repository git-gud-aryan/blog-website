<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])) {
  echo "Unauthorized 🚫";
  exit;
}

$id = $_GET['id'];

$conn->query("DELETE FROM posts WHERE id=$id");

header("Location: admin.php");
?>