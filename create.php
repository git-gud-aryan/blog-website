<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Create Post</title>

<style>
body {
  font-family: Arial;
  background: linear-gradient(135deg, #667eea, #764ba2);
  margin: 0;
}

/* MAIN CARD */
.container {
  width: 500px;
  margin: 60px auto;
  background: white;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
}

/* TITLE */
h2 {
  text-align: center;
  margin-bottom: 20px;
}

/* INPUTS */
input, textarea, select {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 14px;
}

/* TEXTAREA BIG */
textarea {
  height: 120px;
  resize: none;
}

/* BUTTON */
button {
  width: 100%;
  padding: 12px;
  background: linear-gradient(45deg, #667eea, #764ba2);
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  opacity: 0.9;
  transform: scale(1.02);
}

/* IMAGE PREVIEW */
img {
  width: 100%;
  margin-top: 10px;
  border-radius: 10px;
  display: none;
}
</style>

</head>

<body>

<div class="container">
  <h2>Create New Post</h2>

  <form method="POST">
    
    <input type="text" name="title" placeholder="Post Title" required>

    <textarea name="content" placeholder="Write your content..." required></textarea>

    <input type="text" name="image" placeholder="Image file name (example: ai.jpg)" oninput="previewImage(this.value)">

    <img id="preview">

    <select name="category">
      <option value="Technology">Technology</option>
      <option value="Mental Health">Mental Health</option>
    </select>

    <button name="submit">Publish Post </button>

  </form>

<?php
if(isset($_POST['submit'])) {

  $title = $_POST['title'];
  $content = $_POST['content'];
  $image = $_POST['image'];
  $category = $_POST['category'];

  $conn->query("INSERT INTO posts (title, content, image, category) 
  VALUES ('$title', '$content', '$image', '$category')");

  echo "<p style='color:green; text-align:center;'>Post Published Successfully!</p>";
}
?>

</div>

<script>
function previewImage(name) {
  let img = document.getElementById("preview");
  if(name != "") {
    img.src = "images/" + name;
    img.style.display = "block";
  } else {
    img.style.display = "none";
  }
}
</script>

</body>
</html>