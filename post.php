<?php
session_start();
include 'config.php';

// GET POST ID SAFELY
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// HANDLE COMMENT SUBMISSION
if (isset($_POST['submit']) && $id > 0) {
    $comment = $_POST['comment'];

    if (!empty($comment)) {
        $username = $_SESSION['user'] ?? 'Guest';

        $conn->query("INSERT INTO comments (post_id, comment, username)
        VALUES ($id, '$comment', '$username')");
    }
}

// FETCH POST DATA
$result = $conn->query("SELECT * FROM posts WHERE id=$id");
$post = $result->fetch_assoc();

// IF POST NOT FOUND
if (!$post) {
    echo "Post not found!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $post['title']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav>
  <h2>My Blog</h2>
</nav>

<!-- BLOG CONTENT -->
<div style="padding: 40px; max-width: 800px; margin: auto;">

    <h1><?php echo $post['title']; ?></h1>

    <img src="images/<?php echo $post['image']; ?>" 
         style="width:100%; margin:20px 0; border-radius:10px;">

    <p><?php echo $post['content']; ?></p>
<?php if(isset($_SESSION['user'])) { ?>
  <a href="like.php?id=<?php echo $id; ?>">❤️ Like</a>
<?php } else { ?>
  <p style="color:red;">Login to like</p>
<?php } ?>
<p>❤️ <?php echo $post['likes']; ?> Likes</p>

    <hr>

    <!-- COMMENTS -->
    <h3>Comments</h3>

    <form method="POST">
        <textarea name="comment" placeholder="Write a comment..." required></textarea><br>
        <button name="submit">Post Comment</button>
    </form>

    <br>

    <!-- DISPLAY COMMENTS -->
    <?php
    $comments = $conn->query("SELECT * FROM comments WHERE post_id=$id ORDER BY created_at DESC");

    while ($row = $comments->fetch_assoc()) {
        echo "<p><b>" . htmlspecialchars($row['username']) . ":</b> " . htmlspecialchars($row['comment']) . "</p>";
    }
    ?>

</div>

</body>
</html>