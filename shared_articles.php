<?php
include 'config.php';
if(!isset($_SESSION['user'])) header("Location:login.php");

// get current user id
$u = $_SESSION['user'];
$res = $conn->query("SELECT id FROM users WHERE username='$u'");
$user = $res->fetch_assoc();
$uid = $user['id'];

// fetch shared articles
$sql = "SELECT a.*, u.username AS author_name 
        FROM shared_articles s 
        JOIN articles a ON s.article_id = a.id 
        JOIN users u ON a.author_id = u.id
        WHERE s.user_id = $uid";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Shared Articles - EduNews</title>
<style>
body {
  font-family: "Poppins", Arial, sans-serif;
  background: linear-gradient(135deg, #74b9ff, #a29bfe);
  margin: 0;
  min-height: 100vh;
}

header {
  background: #0984e3;
  color: white;
  padding: 15px;
  text-align: center;
  font-size: 22px;
  letter-spacing: 1px;
}

.container {
  width: 90%;
  max-width: 900px;
  margin: 30px auto;
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

h2 {
  text-align: center;
  color: #2d3436;
}

.article {
  background: #f8f9fa;
  border-radius: 10px;
  padding: 15px;
  margin: 15px 0;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.article img {
  max-width: 100%;
  border-radius: 8px;
  margin-bottom: 10px;
}

.article h3 {
  color: #0984e3;
  margin-bottom: 6px;
}

.article p {
  color: #2d3436;
  line-height: 1.4em;
}

.no-articles {
  text-align: center;
  padding: 20px;
  color: #636e72;
}

.back {
  display: inline-block;
  text-decoration: none;
  margin-top: 20px;
  color: #0984e3;
  font-weight: bold;
  text-align: center;
  width: 100%;
}
.back:hover {
  text-decoration: underline;
}
</style>
</head>
<body>

<header>📚 Shared Articles</header>

<div class="container">
<h2>Articles You Can Edit</h2>

<?php if($result->num_rows > 0): ?>
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="article">
      <h3><?= htmlspecialchars($row['title']) ?></h3>
      <p><small>Author: <?= htmlspecialchars($row['author_name']) ?></small></p>
      <?php if($row['image']): ?>
        <img src="<?= htmlspecialchars($row['image']) ?>" alt="Article image">
      <?php endif; ?>
      <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <div class="no-articles">
    <p>🚫 No shared articles found.</p>
    <p>Once another writer or admin shares an article with you, it will appear here!</p>
  </div>
<?php endif; ?>

<a href="index.php" class="back">← Back to Home</a>
</div>

</body>
</html>
