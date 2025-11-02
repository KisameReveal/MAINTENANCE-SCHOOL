<?php 
include 'config.php';
if(!isset($_SESSION['user'])) die("Login required");

$id = $_GET['id'];
$u = $_SESSION['user'];
$uid = $conn->query("SELECT id FROM users WHERE username='$u'")->fetch_assoc()['id'];
$conn->query("INSERT INTO edit_requests(article_id,requester_id) VALUES($id,$uid)");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Request - EduNews</title>
<style>
body {
  font-family: "Poppins", Arial, sans-serif;
  background: linear-gradient(135deg, #81ecec, #74b9ff);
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
  color: #0984e3;
  margin-bottom: 15px;
}

p {
  color: #2d3436;
  font-size: 16px;
  margin-bottom: 20px;
}

.success {
  background: #dff9fb;
  padding: 15px;
  border-radius: 8px;
  color: #00b894;
  font-weight: bold;
}

a.btn {
  background: #0984e3;
  color: white;
  padding: 8px 15px;
  border-radius: 8px;
  text-decoration: none;
  transition: 0.3s;
}

a.btn:hover {
  background: #74b9ff;
}
</style>
</head>
<body>

<div class="container">
  <h2>✅ Edit Request Sent!</h2>
  <p class="success">Your request to edit this article has been successfully sent to the admin.</p>
  <p>🕒 Please wait for approval.</p>
  <a href="index.php" class="btn">← Back to Home</a>
</div>

</body>
</html>
