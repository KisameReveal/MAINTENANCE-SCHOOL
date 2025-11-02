<?php
include 'config.php';
if($_SESSION['role'] != 'admin') die("Access denied");

$article_id = $_POST['article_id'];
$user_id = $_POST['user_id'];

// Check if already shared
$check = $conn->query("SELECT * FROM shared_articles WHERE article_id=$article_id AND user_id=$user_id");
if($check->num_rows == 0){
  $conn->query("INSERT INTO shared_articles (article_id, user_id) VALUES ($article_id, $user_id)");
  echo "<script>alert('✅ Article shared successfully!');window.location='index.php';</script>";
} else {
  echo "<script>alert('⚠️ This article is already shared with that user.');window.location='index.php';</script>";
}
?>
