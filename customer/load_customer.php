<?php
require __DIR__ . '/../vendor/autoload.php';
use Morilog\Jalali\Jalalian;

session_start();
require __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo "دسترسی غیرمجاز";
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    echo "مشتری یافت نشد";
    exit;
}

// اطلاعات مشتری
$stmt = $pdo->prepare("SELECT c.*, CONCAT(u.first_name,' ',u.last_name) AS tour_seller_name FROM customers c LEFT JOIN users u ON u.id=c.tour_seller_id WHERE c.id=? LIMIT 1");
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

// تماس‌ها
$callsStmt = $pdo->prepare("
    SELECT cl.*, CONCAT(u.first_name,' ',u.last_name) AS answered_by_name 
    FROM calls cl 
    LEFT JOIN users u ON u.id = cl.answered_by
    WHERE cl.customer_id = ?
    ORDER BY cl.call_date DESC
");
$callsStmt->execute([$id]);
$calls = $callsStmt->fetchAll(PDO::FETCH_ASSOC);

// تورها
$toursStmt = $pdo->prepare("SELECT * FROM tours WHERE customer_id=?");
$toursStmt->execute([$id]);
$tours = $toursStmt->fetchAll(PDO::FETCH_ASSOC);

// بارگذاری قالب main_content.php
ob_start();
include __DIR__ . '/main_content.php';
$html = ob_get_clean();

echo $html;
