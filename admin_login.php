<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
body {
  font-family: Arial;
  background: #f4f4f4;
}

.container {
  width: 300px;
  margin: 100px auto;
  padding: 30px;
  background: white;
  border-radius: 10px;
  box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
  text-align: center;
}

input {
  width: 90%;
  padding: 10px;
  margin: 10px 0;
}

button {
  padding: 10px 20px;
  background: black;
  color: white;
  border: none;
  cursor: pointer;
}
</style>

</head>

<body>

<div class="container">
  <h2>Admin Login</h2>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="login">Login</button>
  </form>

<?php
if(isset($_POST['login'])) {

  $u = $_POST['username'];
  $p = $_POST['password'];

  // CHECK FROM DATABASE
  $res = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");

  if($res->num_rows > 0) {

    // LOGIN SUCCESS
    $_SESSION['admin'] = $u;
    header("Location: admin.php");
    exit;

  } else {
    echo "<p style='color:red;'>Invalid admin login</p>";
  }
}
?>

</div>

</body>
</html>