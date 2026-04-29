<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Signup</title>
<style>
body { font-family: Arial; background: #f4f4f4; }
.container {
  width: 300px;
  margin: 100px auto;
  padding: 30px;
  background: white;
  border-radius: 10px;
  box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
  text-align: center;
}
input { width: 90%; padding: 10px; margin: 10px 0; }
button { padding: 10px 20px; background: black; color: white; border: none; }
</style>
</head>

<body>

<div class="container">
  <h2>Signup</h2>

  <form method="POST">
    <input name="username" placeholder="Username" required><br>
    <input name="password" type="password" placeholder="Password" required><br>
    <button name="signup">Signup</button>
  </form>

<?php
if(isset($_POST['signup'])) {
  $u = $_POST['username'];
  $p = $_POST['password'];

  $conn->query("INSERT INTO users (username, password) VALUES ('$u','$p')");
  echo "<p style='color:green;'>User created!</p>";
}
?>
</div>

</body>
</html>