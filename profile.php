<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$username = $_SESSION['user'];

// UPDATE PROFILE
if(isset($_POST['update'])) {

  $bio = $_POST['bio'];
  $image = $_POST['image'];

  $conn->query("UPDATE users SET bio='$bio', image='$image' WHERE username='$username'");
}

// FETCH USER DATA
$res = $conn->query("SELECT * FROM users WHERE username='$username'");
$user = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

<style>
body {
  font-family: Arial;
  background: linear-gradient(135deg, #667eea, #764ba2);
  margin:0;
}

/* CARD */
.container {
  width: 400px;
  margin: 60px auto;
  background: white;
  padding: 30px;
  border-radius: 15px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* IMAGE */
.profile-img {
  width:100px;
  height:100px;
  border-radius:50%;
  object-fit:cover;
  margin-bottom:10px;
}

/* INPUTS */
textarea, input {
  width:90%;
  padding:10px;
  margin:10px 0;
  border-radius:8px;
  border:1px solid #ccc;
}

/* BUTTON */
button {
  padding:10px 20px;
  background:#667eea;
  color:white;
  border:none;
  border-radius:8px;
  cursor:pointer;
}
</style>

</head>

<body>

<div class="container">

  <h2><?php echo $username; ?>'s Profile</h2>

  <img class="profile-img" src="images/<?php echo $user['image'] ?: 'default.png'; ?>">

  <p><?php echo $user['bio'] ?: 'No bio added yet.'; ?></p>

  <hr>

  <h3>Edit Profile</h3>

  <form method="POST">

    <input type="text" name="image" placeholder="Image name (example: me.jpg)">

    <textarea name="bio" placeholder="Write about yourself..."></textarea>

    <button name="update">Update Profile</button>

  </form>

</div>

</body>
</html>