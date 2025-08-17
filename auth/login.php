<?php
session_start();
require __DIR__ . '/../config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // ذخیره اطلاعات در سشن بعد از تایید رمز
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];  // نقش کاربر رو هم ذخیره کن

        header("Location: ../index.php");
        exit;
    } else {
        $error = "نام کاربری یا رمز عبور اشتباه است.";
    }
}
?>
<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8" />
<title>ورود</title>
<head>
    <link rel="stylesheet" href="public/css/style.css">

<meta charset="UTF-8" />
<title>ایجاد کاربر جدید</title>
<style>
  body {
    font-family: 'IranSans' !important;
    background: #f4f4f4ff;
    padding: 0px 0px;
    display: flex
;
    justify-content: flex-start;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;
  }

  form {
    background: #fff;
    padding: 30px 40px;
    border-radius: 12px;
border:1px solid #eaeaeaff ;
   width: 100%;
    max-width: 420px;
    transition: box-shadow 0.3s ease;
    font-family:'IranSans'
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
<h2 style="text-align:center;">ورود به سیستم</h2>
<form method="POST" action="">
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <input type="text" name="username" placeholder="نام کاربری" required>
    <input type="password" name="password" placeholder="رمز عبور" required>
    <button type="submit">ورود</button>
</form>
</body>
</html>
