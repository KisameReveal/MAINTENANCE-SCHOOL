<?php
include 'config.php';
if(!isset($_SESSION['user'])) header("Location:login.php");

if($_SERVER['REQUEST_METHOD']=='POST'){
  $title = $_POST['title'];
  $content = $_POST['content'];
  $img = "";

  if(!empty($_FILES['img']['name'])){
    $img = 'upload_' . time() . basename($_FILES['img']['name']);
    move_uploaded_file($_FILES['img']['tmp_name'], $img);
  }

  $u = $_SESSION['user'];
  $uid = $conn->query("SELECT id FROM users WHERE username='$u'")->fetch_assoc()['id'];
  $conn->query("INSERT INTO articles(title,content,image,author_id) VALUES('$title','$content','$img',$uid)");
  header("Location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Post Article - EduNews</title>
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
  border-radius: 12px;
  padding: 30px 40px;
  width: 450px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

h2 {
  text-align: center;
  color: #2d3436;
  margin-bottom: 20px;
}

input[type=text], textarea, input[type=file] {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  border: 1px solid #dcdde1;
  border-radius: 8px;
  font-size: 14px;
}

button {
  background: #0984e3;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 8px;
  font-size: 15px;
  width: 100%;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #74b9ff;
}

a.back {
  display: inline-block;
  text-decoration: none;
  margin-top: 15px;
  color: #0984e3;
  text-align: center;
  width: 100%;
  font-size: 14px;
}

a.back:hover {
  text-decoration: underline;
}

.preview {
  margin-top: 10px;
  text-align: center;
}
.preview img {
  max-width: 100%;
  border-radius: 8px;
  margin-top: 8px;
  display: none;
}
</style>
</head>
<body>

<div class="container">
  <h2>📝 Post New Article</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" placeholder="Enter article title" required>

    <label>Content:</label>
    <textarea name="content" rows="5" placeholder="Write your article here..." required></textarea>

    <label>Image:</label>
    <input type="file" name="img" accept="image/*" id="imgInput">
    
    <div class="preview">
      <img id="previewImg" alt="Preview">
    </div>

    <button type="submit">📤 Publish Article</button>
  </form>

  <a href="index.php" class="back">← Back to Home</a>
</div>

<script>
document.getElementById('imgInput').addEventListener('change', function(event) {
  const file = event.target.files[0];
  const preview = document.getElementById('previewImg');
  if (file) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
    }
    reader.readAsDataURL(file);
  } else {
    preview.style.display = 'none';
  }
});
</script>

</body>
</html>
