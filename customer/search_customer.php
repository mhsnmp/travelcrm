<?php
require __DIR__ . '/../vendor/autoload.php';
use Morilog\Jalali\Jalalian;

session_start();
require __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$term = trim($_GET['term'] ?? '');

if ($term === '') {
    echo json_encode([]);
    exit;
}

// جستجو در شماره تماس، نام، نام خانوادگی و ایمیل
$stmt = $pdo->prepare("
    SELECT id, first_name, last_name, phone 
    FROM customers 
    WHERE phone LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ? 
    ORDER BY first_name LIMIT 10
");
$like = "%$term%";
$stmt->execute([$like, $like, $like, $like]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
