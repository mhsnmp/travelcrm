<?php
require '../db_connect.php'; // فایل اتصال به دیتابیس

$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$national_code = trim($_POST['national_code'] ?? '');

$sql = "SELECT * FROM customers WHERE 1=1";
$params = [];

if($first_name) { $sql .= " AND first_name LIKE ?"; $params[] = "%$first_name%"; }
if($last_name) { $sql .= " AND last_name LIKE ?"; $params[] = "%$last_name%"; }
if($phone) { $sql .= " AND phone LIKE ?"; $params[] = "%$phone%"; }
if($national_code) { $sql .= " AND national_code LIKE ?"; $params[] = "%$national_code%"; }

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($customer ?: null);
