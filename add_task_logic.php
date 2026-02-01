<?php
session_start();
require 'db.php';

// Security: User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $user_id = $_SESSION['user_id'];

    if (!empty($title)) {
        // Insert the task attached to this specific user
        $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$user_id, $title]);
    }
}

// Go back to dashboard immediately
header("Location: dashboard.php");
exit;
?>