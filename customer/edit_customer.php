<?php
session_start();
require __DIR__ . '/../config/db.php'; // مسیر به فایل اتصال دیتابیس

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// بررسی اینکه فرم ارسال شده
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['customer_id'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $phone2 = $_POST['phone2'] ?? '';
    $phone3 = $_POST['phone3'] ?? '';
    $instagram_id = $_POST['instagram_id'] ?? '';
    $telegram_id = $_POST['telegram_id'] ?? '';
    $national_code = $_POST['national_code'] ?? '';
    $birth_date = $_POST['birth_date'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $marital_status = $_POST['marital_status'] ?? '';

    $stmt = $pdo->prepare("
        UPDATE customers SET
            first_name = ?, last_name = ?, email = ?, phone = ?, phone2 = ?, phone3 = ?,
            instagram_id = ?, telegram_id = ?, national_code = ?, birth_date = ?, gender = ?, marital_status = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $first_name, $last_name, $email, $phone, $phone2, $phone3,
        $instagram_id, $telegram_id, $national_code, $birth_date, $gender, $marital_status,
        $id
    ]);

    // بازگشت به صفحه مشتری با شماره تلفن قبلی
    header("Location: ../index.php?phone=" . urlencode($phone));
    exit;
}
