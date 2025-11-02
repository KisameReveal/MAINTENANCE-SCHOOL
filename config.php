<?php
$conn = new mysqli("localhost", "root", "", "school_news_simple");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
session_start();
?>
