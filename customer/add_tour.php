<?php
session_start();
require __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$error = '';
$customers = $pdo->query("SELECT id, first_name, last_name FROM customers ORDER BY first_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'] ?? '';
    $tour_name = trim($_POST['tour_name'] ?? '');
    $price = $_POST['price'] ?? '';
    $date = $_POST['date'] ?? '';

    if ($customer_id && $tour_name && $price && $date) {
        $stmt = $pdo->prepare("INSERT INTO tours (customer_id, tour_name, price, date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$customer_id, $tour_name, $price, $date]);
        header("Location: ../index.php");
        exit;
    } else {
        $error = "تمام فیلدها باید پر شوند.";
    }
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8" />
<title>افزودن خرید تور</title>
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
<h2 style="text-align:center;">افزودن خرید تور</h2>
<form method="POST" action="">
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <select name="customer_id" required>
        <option value="">انتخاب مشتری</option>
        <?php foreach ($customers as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['first_name'] . " " . $c['last_name']) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="tour_name" placeholder="نام تور" required>
    <input type="number" step="0.01" name="price" placeholder="مبلغ" required>
    <input type="date" name="date" required>
    <button type="submit">ثبت خرید تور</button>
</form>
</body>
</html>
