<?php
session_start();
require __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$customer_id = $_POST['customer_id'] ?? null;
$tour_name = $_POST['tour_name'] ?? '';
$price = $_POST['price'] ?? 0;
$date = $_POST['date'] ?? null;
$user_id = $_SESSION['user_id'];  // فقط از سشن بگیر!

if (!$customer_id || !$tour_name || !$price || !$date) {
    die("اطلاعات ناقص است.");
}

$stmt = $pdo->prepare("INSERT INTO tours (customer_id, tour_name, price, date, user_id) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$customer_id, $tour_name, $price, $date, $user_id]);

header("Location: ../index.php");
exit;
