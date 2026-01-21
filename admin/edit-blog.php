<?php
session_start();
require_once '../config/config.php';
//require_once '../sql/blogclass.php';

//Only admin can edit
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get blog ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid blog ID.");
}
$blogId = (int) $_GET['id'];

//Create Blog object
$blogObj = new Blog($pdo);
$blog = $blogObj->getBlogById($blogId);

if (!$blog) {
    die("Blog not found.");
}

//Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']);
    $subtitle = trim($_POST['subtitle']);
    $content  = trim($_POST['content']);
    $image    = $blog['image']; // Keep old image by default

    // Handle new image upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../uploads/';
        $fileName = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = 'uploads/' . $fileName;
        }
    }

    $blogObj->updateBlog($blogId, $title, $subtitle, $content, $image);
    header("Location: blog-list.php?msg=Blog updated successfully");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Edit Blog</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($blog['title']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Subtitle</label>
            <input type="text" name="subtitle" value="<?= htmlspecialchars($blog['subtitle']) ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" rows="5" class="form-control" required><?= htmlspecialchars($blog['content']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Current Image</label><br>
            <img src="../<?= $blog['image'] ?>" width="150">
        </div>
        <div class="mb-3">
            <label>New Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Update Blog</button>
        <a href="blog-list.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
