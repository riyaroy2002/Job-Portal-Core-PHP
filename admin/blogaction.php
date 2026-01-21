<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $blogId = $_POST['blog_id'] ?? null;
    $action = $_POST['action'] ?? null;

    if (!is_numeric($blogId)) {
        echo "Invalid Blog ID.";
        exit;
    }

    switch ($action) {
        case 'approve':
            $stmt = $pdo->prepare("UPDATE blogs SET status = 'approved' WHERE id = :id");
            $stmt->bindParam(':id', $blogId, PDO::PARAM_INT);
            $stmt->execute();
            break;

        case 'reject':
            $stmt = $pdo->prepare("UPDATE blogs SET status = 'rejected' WHERE id = :id");
            $stmt->bindParam(':id', $blogId, PDO::PARAM_INT);
            $stmt->execute();
            break;

        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = :id");
            $stmt->bindParam(':id', $blogId, PDO::PARAM_INT);
            $stmt->execute();
            break;

        default:
            echo "Invalid action.";
            exit;
    }

    header("Location: blog-list.php"); // Adjust path if needed
    exit;
} else {
    echo "Invalid request method.";
}
?>