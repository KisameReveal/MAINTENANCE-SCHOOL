<?php
include 'config.php';
if($_SESSION['role'] != 'admin') die("Admins only");
$requests = $conn->query("
  SELECT r.id, r.status, a.title, u.username AS requester 
  FROM edit_requests r
  JOIN articles a ON r.article_id = a.id
  JOIN users u ON r.requester_id = u.id
  ORDER BY r.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Edit Requests - EduNews</title>
<style>
body {
  font-family: "Poppins", Arial, sans-serif;
  background: linear-gradient(135deg, #74b9ff, #a29bfe);
  margin: 0;
  padding: 0;
}
header {
  background: #0984e3;
  color: white;
  text-align: center;
  padding: 15px;
  font-size: 22px;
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
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  padding: 10px;
  border-bottom: 1px solid #ddd;
  text-align: left;
}
th {background: #f1f2f6;}
.status-pending {color: orange; font-weight: bold;}
.status-accepted {color: green; font-weight: bold;}
.status-rejected {color: red; font-weight: bold;}
.btn {
  text-decoration: none;
  padding: 6px 10px;
  border-radius: 6px;
  color: white;
  font-size: 14px;
}
.btn-accept {background: #00b894;}
.btn-reject {background: #d63031;}
.btn-accept:hover {background: #55efc4;}
.btn-reject:hover {background: #ff7675;}
.back {
  display: inline-block;
  margin-top: 15px;
  color: #0984e3;
  text-decoration: none;
}
.back:hover {text-decoration: underline;}
</style>
</head>
<body>

<header>📝 Manage Edit Requests</header>

<div class="container">
<table>
  <tr>
    <th>ID</th>
    <th>Article</th>
    <th>Requester</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
  <?php if($requests->num_rows > 0): ?>
    <?php while($r = $requests->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['requester']) ?></td>
        <td>
          <span class="status-<?= $r['status'] ?>">
            <?= ucfirst($r['status']) ?>
          </span>
        </td>
        <td>
          <?php if($r['status'] == 'pending'): ?>
            <a href="update_request.php?id=<?= $r['id'] ?>&status=accepted" class="btn btn-accept">Accept</a>
            <a href="update_request.php?id=<?= $r['id'] ?>&status=rejected" class="btn btn-reject">Reject</a>
          <?php else: ?>
            <em>No actions</em>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="5" style="text-align:center;">No edit requests yet.</td></tr>
  <?php endif; ?>
</table>
<a href="index.php" class="back">← Back to Home</a>
</div>

</body>
</html>
