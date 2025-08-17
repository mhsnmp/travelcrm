<?php
require __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$customer_id = $_POST['customer_id'];
$user_id     = $_SESSION['user_id'];
$reason      = $_POST['reason'];
$call_date   = date('Y-m-d H:i:s');

$answered_by = $_SESSION['user_id']; // کاربر لاگین‌شده به عنوان پاسخ‌دهنده

$stmt = $pdo->prepare("
    INSERT INTO calls (customer_id, user_id, reason, answered_by, call_date)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->execute([$customer_id, $user_id, $reason, $answered_by, $call_date]);

header("Location: ../index.php?id=" . $customer_id);
exit;
