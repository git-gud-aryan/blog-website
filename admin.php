<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body {
  font-family: Arial;
  margin: 0;
  background: #f4f6f9;
}

/* NAVBAR */
.navbar {
  background: #111;
  color: white;
  padding: 15px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.profile {
  display: flex;
  align-items: center;
}

.profile img {
  width: 35px;
  height: 35px;
  border-radius: 50%;
  margin-right: 10px;
}

/* CONTAINER */
.container {
  padding: 30px;
}

/* TABLE */
table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 10px;
  overflow: hidden;
}

th, td {
  padding: 12px;
  text-align: left;
}

th {
  background: #222;
  color: white;
}

tr:nth-child(even) {
  background: #f9f9f9;
}

/* DELETE BUTTON */
.delete {
  color: red;
  text-decoration: none;
  font-weight: bold;
}

/* BACK BUTTON */
.back {
  display: inline-block;
  margin-bottom: 15px;
  text-decoration: none;
  color: #333;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
  <h2>⚙ Admin Dashboard</h2>

  <div class="profile">
    <img src="images/myphoto.jpg">
    <span><?php echo $_SESSION['admin']; ?></span>
  </div>
</div>

<div class="container">

<a href="index.php" class="back">← Back to Home</a>

<h3>All Blog Posts</h3>

<table>
<tr>
  <th>ID</th>
  <th>Title</th>
  <th>Category</th>
  <th>Likes</th>
  <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM posts ORDER BY id DESC");

while($row = $result->fetch_assoc()) {
?>

<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['title']; ?></td>
  <td><?php echo $row['category']; ?></td>
  <td><?php echo $row['likes']; ?></td>
  <td>
    <a class="delete" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
  </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>