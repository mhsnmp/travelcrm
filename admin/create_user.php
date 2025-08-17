<?php
session_start();
require __DIR__ . '/../config/db.php';

// فقط ادمین اجازه دسترسی داره
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (empty($username) || empty($password)) {
        $error = 'نام کاربری و رمز عبور را وارد کنید.';
    } else {
        // بررسی تکراری بودن نام کاربری
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'این نام کاربری قبلاً ثبت شده است.';
        } else {
            // هش کردن رمز عبور
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // ذخیره کاربر جدید
            $insert = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            if ($insert->execute([$username, $hashedPassword, $role])) {
                $success = 'کاربر با موفقیت ساخته شد.';
            } else {
                $error = 'خطا در ذخیره کاربر.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa">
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
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;
  }

  form {
    background: #fff;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 64, 128, 0.15);
    width: 100%;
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
<h2 style="text-align:center;">ایجاد کاربر جدید</h2>

<form method="POST" action="">
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <input type="text" name="username" placeholder="نام کاربری" required>
    <input type="password" name="password" placeholder="رمز عبور" required>
    <select name="role">
        <option value="user">کاربر عادی</option>
        <option value="admin">ادمین</option>
    </select>
    <button type="submit">ساخت کاربر</button>
</form>

</body>
</html>
