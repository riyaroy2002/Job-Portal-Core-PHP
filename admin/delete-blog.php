<?php
session_start();
require_once '../config/config.php';
require_once '../sql/blogclass.php';

// Only admin can delete
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get blog ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid blog ID.");
}
$blogId = (int) $_GET['id'];

// Delete blog
$blogObj = new Blog($pdo);
$blogObj->deleteBlog($blogId);

header("Location: blog-list.php?msg=Blog deleted successfully");
exit;
?>