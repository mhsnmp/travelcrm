<?php
require __DIR__ . '/../config/db.php';
$username = 'admin';
$password = 'StrongPass123'; // این را بعد از اجرا تغییر دهید
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
try {
    $stmt->execute([$username, $hash]);
    echo "ادمین ساخته شد. لطفاً این فایل را حذف یا غیرفعال کنید.";
} catch (Exception $e) {
    echo "خطا: " . $e->getMessage();
}
