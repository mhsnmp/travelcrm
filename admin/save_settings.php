<?php
require __DIR__ . '/config/db.php';

foreach ($_POST as $key => $value) {
    if($key == 'sms_enabled') {
        $value = 1;
    }
    $stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE name = ?");
    $stmt->execute([$value, $key]);
}

// اگر sms_enabled ارسال نشده، یعنی تیکش برداشته شده → مقدار صفر
if(!isset($_POST['sms_enabled'])) {
    $stmt = $pdo->prepare("UPDATE settings SET value = 0 WHERE name = 'sms_enabled'");
    $stmt->execute();
}

echo json_encode(['status' => 'success', 'message' => 'تنظیمات ذخیره شد']);
