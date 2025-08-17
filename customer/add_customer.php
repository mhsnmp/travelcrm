<?php
session_start();
require __DIR__ . '/../config/db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone          = $_POST['phone'] ?? '';
    $first_name     = $_POST['first_name'] ?? '';
    $last_name      = $_POST['last_name'] ?? '';
    $birth_date     = $_POST['birth_date'] ?? null;
    $gender         = $_POST['gender'] ?? null;
    $email          = $_POST['email'] ?? null;
    $instagram_id   = $_POST['instagram_id'] ?? null;
    $telegram_id    = $_POST['telegram_id'] ?? null;
    $phone2         = $_POST['phone2'] ?? null;
    $phone3         = $_POST['phone3'] ?? null;
    $national_code  = $_POST['national_code'] ?? null;
    $marital_status = $_POST['marital_status'] ?? null;

    // اگر مشتری با این شماره وجود دارد، آپدیت کن
    $stmt = $pdo->prepare("SELECT id FROM customers WHERE phone = ?");
    $stmt->execute([$phone]);
    $existing = $stmt->fetch();

    if ($existing) {
        $sql = "UPDATE customers SET 
                    first_name = ?, 
                    last_name = ?, 
                    birth_date = ?, 
                    gender = ?, 
                    email = ?, 
                    instagram_id = ?, 
                    telegram_id = ?, 
                    phone2 = ?, 
                    phone3 = ?, 
                    national_code = ?, 
                    marital_status = ?
                WHERE phone = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $first_name, $last_name, $birth_date, $gender, $email,
            $instagram_id, $telegram_id, $phone2, $phone3, $national_code,
            $marital_status, $phone
        ]);
    } else {
        $sql = "INSERT INTO customers 
                    (first_name, last_name, phone, birth_date, gender, email, instagram_id, telegram_id, phone2, phone3, national_code, marital_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $first_name, $last_name, $phone, $birth_date, $gender, $email,
            $instagram_id, $telegram_id, $phone2, $phone3, $national_code,
            $marital_status
        ]);
    }

    header("Location: ../index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8" />
<title>افزودن مشتری</title>
<head>
    <link rel="stylesheet" href="public/css/style.css">

<meta charset="UTF-8" />
<title>ایجاد کاربر جدید</title>
<style>
  body {
    font-family: 'IranSans' !important;
    background: #f0f4f8;
    padding: 40px 20px;
    display: flex
;
    justify-content: flex-start;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;
  }

  form {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    width: 90%;
    border:1px solid #d8d8d8ff;
    max-width: 420px;
    transition: box-shadow 0.3s ease;
  }

  form:hover {
    box-shadow: 0 15px 35px rgba(0, 64, 128, 0.25);
  }

  h2 {
    text-align: center;
    color: #004080;
    margin-bottom: 30px;
    font-weight: 700;
    letter-spacing: 1px;
  }

  input, select {
    width: 100%;
    text-align: right;
    padding: 12px 15px;
    margin: 14px 0;
    border: 1.8px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
    box-sizing: border-box;
  }

  input:focus, select:focus {
    border-color: #004080;
    outline: none;
    box-shadow: 0 0 6px #004080aa;
  }

  button {
    width: 100%;
    padding: 14px;
    margin-top: 20px;
    background: #004080;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  button:hover {
    background: #002850;
  }

  .error, .success {
    padding: 12px 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-weight: 600;
    box-sizing: border-box;
  }

  .error {
    background-color: #ffe1e1;
    color: #b00000;
    border: 1.5px solid #b00000;
  }

  .success {
    background-color: #d4edda;
    color: #155724;
    border: 1.5px solid #155724;
  }
</style>
</head>
<body>
<h2 style="text-align:center;">افزودن مشتری جدید</h2>
<form method="POST" action="">
    <input type="text" name="phone" placeholder="شماره تلفن" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
    <input type="text" name="first_name" placeholder="نام" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
    <input type="text" name="last_name" placeholder="نام خانوادگی" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">

    <label>تاریخ تولد (اختیاری):</label>
    <input type="date" name="birth_date" value="<?= htmlspecialchars($_POST['birth_date'] ?? '') ?>">

    <label>جنسیت (اختیاری):</label>
    <select name="gender">
        <option value="" <?= empty($_POST['gender']) ? 'selected' : '' ?>>انتخاب کنید</option>
        <option value="male" <?= (($_POST['gender'] ?? '') === 'male') ? 'selected' : '' ?>>مرد</option>
        <option value="female" <?= (($_POST['gender'] ?? '') === 'female') ? 'selected' : '' ?>>زن</option>
        <option value="other" <?= (($_POST['gender'] ?? '') === 'other') ? 'selected' : '' ?>>سایر</option>
    </select>

    <input type="email" name="email" placeholder="ایمیل (اختیاری)" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <input type="text" name="instagram_id" placeholder="آیدی اینستاگرام (اختیاری)" value="<?= htmlspecialchars($_POST['instagram_id'] ?? '') ?>">
    <input type="text" name="telegram_id" placeholder="آیدی تلگرام (اختیاری)" value="<?= htmlspecialchars($_POST['telegram_id'] ?? '') ?>">
    <input type="text" name="phone2" placeholder="شماره تماس دوم (اختیاری)" value="<?= htmlspecialchars($_POST['phone2'] ?? '') ?>">
    <input type="text" name="phone3" placeholder="شماره تماس سوم (اختیاری)" value="<?= htmlspecialchars($_POST['phone3'] ?? '') ?>">
    <input type="text" name="national_code" placeholder="کد ملی (اختیاری)" value="<?= htmlspecialchars($_POST['national_code'] ?? '') ?>">

    <label>وضعیت تاهل (اختیاری):</label>
    <select name="marital_status">
        <option value="" <?= empty($_POST['marital_status']) ? 'selected' : '' ?>>انتخاب کنید</option>
        <option value="single" <?= (($_POST['marital_status'] ?? '') === 'single') ? 'selected' : '' ?>>مجرد</option>
        <option value="married" <?= (($_POST['marital_status'] ?? '') === 'married') ? 'selected' : '' ?>>متاهل</option>
    </select>

    <button type="submit">افزودن مشتری</button>
</form>
</body>
</html>
