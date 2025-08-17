<?php
session_start();
require __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['note']))) {
    $note = trim($_POST['note']);
    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO user_notes (user_id, note) VALUES (?, ?)");
    $stmt->execute([$userId, $note]);
}

header("Location: index.php");
exit;
