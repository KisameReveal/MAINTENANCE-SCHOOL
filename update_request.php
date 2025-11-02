<?php
include 'config.php';
if($_SESSION['role'] != 'admin') die("Admins only");

$id = $_GET['id'];
$status = $_GET['status'];

$conn->query("UPDATE edit_requests SET status='$status' WHERE id=$id");
echo "<script>alert('Request marked as $status!');window.location='edit_requests_list.php';</script>";
