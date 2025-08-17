<?php
session_start();
require __DIR__ . '/../config/db.php';

// فقط کاربران وارد شده اجازه دسترسی دارند
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$userRole = $_SESSION['role'] ?? 'user';

// دریافت پارامترهای فیلتر از فرم (GET)
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$filterUserId = $_GET['user_id'] ?? '';
$destination = $_GET['destination'] ?? '';

// --- دریافت لیست کاربران برای انتخاب در فرم (فقط ادمین) ---
$users = [];
if ($userRole === 'admin') {
    $stmtUsers = $pdo->query("SELECT id, username FROM users ORDER BY username ASC");
    $users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);
}

// ساخت شرط‌های WHERE داینامیک برای تماس‌ها و تورها

$whereClausesCalls = [];
$whereParamsCalls = [];
$whereClausesTours = [];
$whereParamsTours = [];

// برای کاربر عادی فقط اطلاعات خودش، برای ادمین می‌تواند فیلتر هم بزند
if ($userRole !== 'admin') {
    $whereClausesCalls[] = "calls.user_id = ?";
    $whereParamsCalls[] = $userId;
    $whereClausesTours[] = "tours.user_id = ?";
    $whereParamsTours[] = $userId;
} else {
    if (!empty($filterUserId)) {
        $whereClausesCalls[] = "calls.user_id = ?";
        $whereParamsCalls[] = $filterUserId;
        $whereClausesTours[] = "tours.user_id = ?";
        $whereParamsTours[] = $filterUserId;
    }
}

if ($startDate !== '') {
    $whereClausesCalls[] = "calls.call_date >= ?";
    $whereParamsCalls[] = $startDate;
    $whereClausesTours[] = "tours.date >= ?";
    $whereParamsTours[] = $startDate;
}
if ($endDate !== '') {
    $whereClausesCalls[] = "calls.call_date <= ?";
    $whereParamsCalls[] = $endDate;
    $whereClausesTours[] = "tours.date <= ?";
    $whereParamsTours[] = $endDate;
}

if ($destination !== '') {
    // فرض شده مقصد در جدول tours و نام ستون destination است
    $whereClausesTours[] = "tours.destination LIKE ?";
    $whereParamsTours[] = "%$destination%";
}

// تبدیل آرایه شرط‌ها به رشته شرط نهایی
$whereCalls = '';
$whereTours = '';
if (count($whereClausesCalls) > 0) {
    $whereCalls = "WHERE " . implode(' AND ', $whereClausesCalls);
}
if (count($whereClausesTours) > 0) {
    $whereTours = "WHERE " . implode(' AND ', $whereClausesTours);
}

// دریافت داده‌های تماس‌ها
$sqlCalls = "SELECT calls.call_date, calls.reason, users.username AS user_name, customers.first_name, customers.last_name
             FROM calls
             LEFT JOIN users ON calls.user_id = users.id
             LEFT JOIN customers ON calls.customer_id = customers.id
             $whereCalls
             ORDER BY calls.call_date DESC";
$stmtCalls = $pdo->prepare($sqlCalls);
$stmtCalls->execute($whereParamsCalls);
$calls = $stmtCalls->fetchAll(PDO::FETCH_ASSOC);

// دریافت داده‌های تورها
$sqlTours = "SELECT tours.tour_name, tours.price, tours.date, tours.destination, users.username AS user_name, customers.first_name, customers.last_name
             FROM tours
             LEFT JOIN users ON tours.user_id = users.id
             LEFT JOIN customers ON tours.customer_id = customers.id
             $whereTours
             ORDER BY tours.date DESC";
$stmtTours = $pdo->prepare($sqlTours);
$stmtTours->execute($whereParamsTours);
$tours = $stmtTours->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8" />
<title>گزارش‌گیری جامع</title>
<style>
  body {
    font-family: Tahoma, sans-serif;
    direction: rtl;
    background: #f5f7fa;
    margin: 0; padding: 20px;
  }
  h2 {
    color: #004080;
  }
  form.filter-form {
    background: white;
    padding: 15px;
    border-radius: 6px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
    margin-bottom: 25px;
    max-width: 900px;
  }
  form.filter-form label {
    display: inline-block;
    margin-left: 10px;
    font-weight: 600;
  }
  form.filter-form input[type="date"],
  form.filter-form select,
  form.filter-form input[type="text"] {
    padding: 7px 10px;
    margin-left: 15px;
    border: 1px solid #bbb;
    border-radius: 5px;
  }
  form.filter-form button {
    background: #004080;
    color: white;
    border: none;
    padding: 8px 20px;
    cursor: pointer;
    border-radius: 5px;
    font-weight: 600;
    margin-left: 10px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 40px;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
    background: white;
  }
  table th, table td {
    border: 1px solid #ddd;
    padding: 10px 12px;
    text-align: center;
  }
  table th {
    background: #004080;
    color: white;
    font-weight: 600;
  }
  table tr:nth-child(even) {
    background: #f9f9f9;
  }
</style>
</head>
<body>

<h2>گزارش جامع تماس‌ها و تورها</h2>

<form method="GET" class="filter-form">
    <label for="start_date">از تاریخ:</label>
    <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">

    <label for="end_date">تا تاریخ:</label>
    <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">

    <?php if ($userRole === 'admin'): ?>
        <label for="user_id">کارمند ثبت‌کننده:</label>
        <select id="user_id" name="user_id">
            <option value="">همه</option>
            <?php foreach ($users as $u): ?>
                <option value="<?= $u['id'] ?>" <?= ($filterUserId == $u['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['username']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

    <label for="destination">مقصد (نام تور):</label>
    <input type="text" id="destination" name="destination" value="<?= htmlspecialchars($destination) ?>" placeholder="مثال: مشهد">

    <button type="submit">فیلتر کن</button>
</form>

<h3>تماس‌ها</h3>
<?php if (count($calls) > 0): ?>
<table>
  <thead>
    <tr>
      <th>تاریخ تماس</th>
      <th>علت تماس</th>
      <th>کارمند ثبت‌کننده</th>
      <th>نام مشتری</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($calls as $call): ?>
    <tr>
      <td><?= htmlspecialchars($call['call_date'] ?? '') ?></td>
      <td><?= htmlspecialchars($call['reason'] ?? '') ?></td>
      <td><?= htmlspecialchars($call['user_name'] ?? '') ?></td>
      <td><?= htmlspecialchars(($call['first_name'] ?? '') . ' ' . ($call['last_name'] ?? '')) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
<p>هیچ تماسی یافت نشد.</p>
<?php endif; ?>

<h3>تورها</h3>
<?php if (count($tours) > 0): ?>
<table>
  <thead>
    <tr>
      <th>نام تور</th>
      <th>قیمت</th>
      <th>تاریخ</th>
      <th>مقصد</th>
      <th>کارمند ثبت‌کننده</th>
      <th>نام مشتری</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($tours as $tour): ?>
    <tr>
      <td><?= htmlspecialchars($tour['tour_name'] ?? '') ?></td>
      <td><?= number_format($tour['price'] ?? 0) ?> تومان</td>
      <td><?= htmlspecialchars($tour['date'] ?? '') ?></td>
      <td><?= htmlspecialchars($tour['destination'] ?? '') ?></td>
      <td><?= htmlspecialchars($tour['user_name'] ?? '') ?></td>
      <td><?= htmlspecialchars(($tour['first_name'] ?? '') . ' ' . ($tour['last_name'] ?? '')) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
<p>هیچ توری‌ای یافت نشد.</p>
<?php endif; ?>

</body>
</html>
