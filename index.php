<?php 
session_start();
include 'config.php'; 
?>

<!DOCTYPE html>
<html>
<head>
<title>My Blog</title>

<style>
body {
  font-family: Arial;
  margin: 0;
}

/* NAVBAR */
nav {
  display:flex;
  justify-content:space-between;
  padding:15px 30px;
  background:#111;
  color:white;
  position:relative;
}

/* MENU */
#menu {
  display:none;
  position:absolute;
  right:30px;
  top:60px;
  background:#1e1e1e;
  padding:15px 0;
  border-radius:12px;
  width:180px;
  box-shadow:0 5px 20px rgba(0,0,0,0.3);
}

#menu a {
  color:white;
  text-decoration:none;
  display:block;
  padding:8px 10px;
}

#menu a:hover {
  background:#333;
  border-radius:6px;
}

/* SEARCH */
.search-box {
  padding:20px;
}

/* GRID */
.grid {
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
  gap:20px;
  padding:20px;
}

.card {
  border:1px solid #ddd;
  border-radius:10px;
  overflow:hidden;
}

.card img {
  width:100%;
  height:200px;
  object-fit:cover;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav>

  <h2>My Blog</h2>

  <!-- MENU BUTTON -->
  <div onclick="toggleMenu()" style="cursor:pointer; font-size:22px;">
    ☰
  </div>

  <!-- DROPDOWN MENU -->
  <div id="menu">

    <p style="color:#aaa; padding:5px 10px; font-size:12px;">MENU</p>

    <a href="index.php">Home</a>
    <a href="#">About</a>
    <a href="create.php">Create</a>
    <a href="admin_login.php">Admin</a>

    <?php if(isset($_SESSION['user'])) { ?>

      <a href="profile.php"><?php echo $_SESSION['user']; ?></a>
      <a href="logout.php">Logout</a>

    <?php } else { ?>

      <a href="login.php">Login</a>
      <a href="signup.php">Signup</a>

    <?php } ?>

  </div>

</nav>

<!-- SEARCH -->
<div class="search-box">
  <form method="GET">
    <input type="text" name="search" placeholder="Search articles..." style="padding:8px; width:250px;">
    <button type="submit">Search</button>
  </form>
</div>

<!-- POSTS -->
<div class="grid">

<?php

$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search != '') {
  $result = $conn->query("SELECT * FROM posts 
    WHERE title LIKE '%$search%' 
    OR content LIKE '%$search%' 
    ORDER BY created_at DESC");
} else {
  $result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
}

if($result->num_rows > 0) {

  while($row = $result->fetch_assoc()) {
?>

  <div class="card">

    <a href="post.php?id=<?php echo $row['id']; ?>" style="text-decoration:none; color:black;">
      
      <img src="images/<?php echo $row['image']; ?>">

      <div style="padding:15px;">
        <h3><?php echo $row['title']; ?></h3>
      </div>

    </a>

  </div>

<?php
  }

} else {
  echo "<p>No posts found</p>";
}
?>

</div>

<!-- JS -->
<script>
function toggleMenu() {
  let menu = document.getElementById("menu");

  if(menu.style.display === "block") {
    menu.style.display = "none";
  } else {
    menu.style.display = "block";
  }
}
</script>

</body>
</html>