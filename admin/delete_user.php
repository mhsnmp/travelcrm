<?php
require 'auth.php';
require 'db.php';
if (!is_admin()) { http_response_code(403); echo "دسترسی غیرمجاز"; exit; }

if (!isset($_GET['id'])) { header("Location: admin_users.php"); exit; }
$id = (int)$_GET['id'];

// جلوگیری از حذف خود مدیر (یا حذف آخرین ادمین ساده‌تر با چک اضافه)
if ($id === $_SESSION['user_id']) {
    header("Location: admin_users.php?msg=" . urlencode("نمی‌توانید خود را حذف کنید."));
    exit;
}

$pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
header("Location: admin_users.php?msg=" . urlencode("کاربر حذف شد."));
exit;
