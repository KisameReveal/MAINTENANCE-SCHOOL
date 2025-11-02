<?php
include 'config.php';
if ($_SESSION['role'] != 'admin') die("Admins only");

$id = $_GET['id'] ?? 0;

// Handle confirmed deletion
if (isset($_POST['confirm']) && $_POST['confirm'] == 'yes') {
  $conn->query("DELETE FROM articles WHERE id=$id");
  echo "<script>alert('🗑️ Article deleted successfully!');window.location='index.php';</script>";
  exit;
}

// Fetch article info for confirmation
$article = $conn->query("SELECT title FROM articles WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Delete Article - EduNews</title>
<style>
body {
  font-family: "Poppins", Arial, sans-serif;
  background: linear-gradient(135deg, #ff7675, #fab1a0);
  margin: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.container {
  background: white;
  padding: 40px 50px;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  max-width: 400px;
}

h2 {
  color: #d63031;
  margin-bottom: 10px;
}

p {
  color: #2d3436;
  font-size: 16px;
  margin-bottom: 25px;
}

button, a.btn {
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
  text-decoration: none;
  color: white;
  margin: 5px;
  transition: 0.3s;
}

button.delete {
  background: #d63031;
}
button.delete:hover {
  background: #ff7675;
}
a.cancel {
  background: #0984e3;
}
a.cancel:hover {
  background: #74b9ff;
}
</style>
</head>
<body>

<div class="container">
  <h2>⚠️ Confirm Deletion</h2>
  <?php if($article): ?>
    <p>Are you sure you want to delete the article titled:<br><strong>"<?= htmlspecialchars($article['title']) ?>"</strong>?</p>
    <form method="post">
      <input type="hidden" name="confirm" value="yes">
      <button type="submit" class="delete">Yes, Delete</button>
      <a href="index.php" class="cancel">Cancel</a>
    </form>
  <?php else: ?>
    <p>❌ Article not found.</p>
    <a href="index.php" class="cancel">Back</a>
  <?php endif; ?>
</div>

</body>
</html>
