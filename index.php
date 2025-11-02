<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>EduNews - Home</title>
<style>
body {
  font-family: "Poppins", Arial, sans-serif;
  background: #eef2f3;
  margin: 0;
  color: #2d3436;
}
header {
  background: #0984e3;
  color: white;
  padding: 12px 0;
  text-align: center;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
header h1 {
  margin: 0;
  font-size: 24px;
}
nav {
  margin-top: 10px;
}
a.btn {
  background: white;
  color: #0984e3;
  padding: 6px 12px;
  text-decoration: none;
  border-radius: 8px;
  margin: 4px;
  display: inline-block;
  transition: 0.3s;
}
a.btn:hover {
  background: #74b9ff;
  color: white;
}
a.logout {
  background: red;
  color: white;
}
a.logout:hover {
  background: #ff7675;
}
.container {
  width: 90%;
  max-width: 900px;
  margin: 20px auto;
}
h2 {
  color: #0984e3;
}
article {
  background: white;
  padding: 15px;
  margin-bottom: 15px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: 0.2s;
}
article:hover {
  transform: translateY(-3px);
}
img {
  max-width: 100%;
  border-radius: 8px;
  margin-bottom: 10px;
}
form.share-form {
  display: inline;
}
form.share-form select {
  padding: 4px;
  border-radius: 5px;
  border: 1px solid #dcdde1;
}
.btn-action {
  background: #0984e3;
  color: white;
  padding: 6px 10px;
  border-radius: 6px;
  text-decoration: none;
  margin-right: 5px;
  display: inline-block;
}
.btn-action:hover {
  background: #74b9ff;
}
.btn-delete {
  background: #d63031;
}
.btn-delete:hover {
  background: #ff7675;
}
.btn-share {
  background: #00b894;
}
.btn-share:hover {
  background: #55efc4;
}
</style>
</head>
<body>

<header>
  <h1>📚 EduNews - School Newspaper System</h1>
  <nav>
    <?php if(!isset($_SESSION['user'])): ?>
      <a href="login.php" class="btn">Login</a>
    <?php else: ?>
      <a href="post_article.php" class="btn">Post</a>
      <a href="shared_articles.php" class="btn">Shared</a>
      <?php if($_SESSION['role'] == 'admin'): ?>
        <a href="edit_requests_list.php" class="btn">Requests</a>
      <?php endif; ?>
      <a href="logout.php" class="btn logout">Logout</a>
    <?php endif; ?>
  </nav>
</header>

<div class="container">
  <h2>📰 Latest Articles</h2>

  <?php
  $result = $conn->query("SELECT a.*, u.username FROM articles a JOIN users u ON a.author_id=u.id ORDER BY created_at DESC");
  if ($result->num_rows == 0) {
    echo "<p>No articles yet. Be the first to post!</p>";
  }
  while($row = $result->fetch_assoc()):
  ?>
  <article>
    <h3><?= htmlspecialchars($row['title']) ?></h3>
    <?php if($row['image']): ?>
      <img src="<?= htmlspecialchars($row['image']) ?>" alt="Article image">
    <?php endif; ?>
    <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
    <p><small>✍️ By <?= htmlspecialchars($row['username']) ?></small></p>

    <?php if(isset($_SESSION['user'])): ?>
      <?php if($_SESSION['role'] == 'admin'): ?>
        <!-- ADMIN CONTROLS -->
        <a href="delete.php?id=<?= $row['id'] ?>" class="btn-action btn-delete">Delete</a>

        <!-- Share Button -->
        <form class="share-form" method="post" action="share_article.php">
          <input type="hidden" name="article_id" value="<?= $row['id'] ?>">
          <select name="user_id" required>
            <option value="">👤 Share to writer...</option>
            <?php
            $writers = $conn->query("SELECT id,username FROM users WHERE role='writer'");
            while($w = $writers->fetch_assoc()):
            ?>
            <option value="<?= $w['id'] ?>"><?= $w['username'] ?></option>
            <?php endwhile; ?>
          </select>
          <button type="submit" class="btn-action btn-share">Share</button>
        </form>

      <?php else: ?>
        <!-- WRITER CONTROLS -->
        <?php
        $u = $_SESSION['user'];
        $uid = $conn->query("SELECT id FROM users WHERE username='$u'")->fetch_assoc()['id'];

        // If writer is the author, show "Request Edit"
        if ($row['username'] == $u) {
          echo "<a href='edit_request.php?id={$row['id']}' class='btn-action'>Request Edit</a>";
        } else {
          // If writer has an approved edit request, show "Edit" button
          $approved = $conn->query("SELECT * FROM edit_requests WHERE article_id={$row['id']} AND requester_id=$uid AND status='accepted'");
          if ($approved->num_rows > 0) {
            echo "<a href='edit_article.php?id={$row['id']}' class='btn-action' style='background:#00b894;'>Edit</a>";
          }
        }
        ?>
      <?php endif; ?>
    <?php endif; ?>
  </article>
  <?php endwhile; ?>
</div>
</body>
</html>
