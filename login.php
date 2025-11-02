<?php include 'config.php'; ?>
<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
  $u = $_POST['username'];
  $p = $_POST['password'];
  $res = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
  if($res->num_rows>0){
    $row = $res->fetch_assoc();
    $_SESSION['user'] = $row['username'];
    $_SESSION['role'] = $row['role'];
    header("Location:index.php");
    exit;
  } else {
    $error = "Invalid username or password!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>EduNews Login</title>
<style>
body {
  margin: 0;
  font-family: "Poppins", Arial, sans-serif;
  background: linear-gradient(135deg, #74b9ff, #a29bfe);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.login-box {
  background: white;
  border-radius: 12px;
  padding: 40px 30px;
  width: 320px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  text-align: center;
}

h2 {
  color: #2d3436;
  margin-bottom: 20px;
}

input {
  width: 90%;
  padding: 10px;
  margin: 8px 0;
  border: 1px solid #dfe6e9;
  border-radius: 8px;
  font-size: 14px;
}

button {
  background: #0984e3;
  color: white;
  border: none;
  padding: 10px 15px;
  border-radius: 8px;
  font-size: 15px;
  width: 100%;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #74b9ff;
}

p.error {
  background: #ffeaea;
  color: #d63031;
  padding: 8px;
  border-radius: 8px;
  margin-bottom: 10px;
}

.footer {
  margin-top: 15px;
  font-size: 13px;
  color: #636e72;
}
</style>
</head>
<body>

<div class="login-box">
  <h2>📚 EduNews Login</h2>

  <?php if(!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="username" placeholder="Enter username" required><br>
    <input type="password" name="password" placeholder="Enter password" required><br>
    <button type="submit">Login</button>
  </form>

  <div class="footer">
    <p>📰 School Newspaper System</p>
  </div>
</div>

</body>
</html>
