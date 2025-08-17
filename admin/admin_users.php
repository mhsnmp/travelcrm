<?php
require 'auth.php';
require 'db.php';

// فقط admin اجازه دارد
if (!is_admin()) {
    http_response_code(403);
    echo "دسترسی غیرمجاز";
    exit;
}

// پیام‌های عملیات
$msg = '';
if (isset($_GET['msg'])) $msg = htmlspecialchars($_GET['msg']);

$stmt = $pdo->query("SELECT id, username, role FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="utf-8">
<title>مدیریت کاربران</title>
<style>
body{font-family:sans-serif; direction:rtl; padding:20px; background:#f6f7fb}
table{width:100%; border-collapse:collapse}
th,td{padding:8px; border:1px solid #ddd; text-align:right}
a.button{padding:6px 10px; background:#2b78e4; color:#fff; text-decoration:none; border-radius:4px}
a.danger{background:#e24b3c}
.top{display:flex; gap:10px; justify-content:flex-end; margin-bottom:12px}
</style>
</head>
<body>
<div class="top">
    <a class="button" href="create_user.php">افزودن کاربر جدید</a>
    <a class="button" href="index.php">بازگشت به جستجو</a>
    <a class="button" href="logout.php">خروج</a>
</div>

<?php if($msg): ?><p style="color:green"><?= $msg ?></p><?php endif; ?>

<h2>لیست کاربران</h2>
<table>
<tr><th>آی‌دی</th><th>نام کاربری</th><th>نقش</th><th>عملیات</th></tr>
<?php foreach($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= htmlspecialchars($u['username']) ?></td>
<td><?= $u['role'] ?></td>
<td>
    <a href="edit_user.php?id=<?= $u['id'] ?>">ویرایش</a>
    <?php if($u['id'] != $_SESSION['user_id']): ?>
        &nbsp;|&nbsp;<a class="danger" href="delete_user.php?id=<?= $u['id'] ?>" onclick="return confirm('آیا از حذف این کاربر مطمئن هستید؟')">حذف</a>
    <?php else: ?>
        &nbsp;|&nbsp;<span style="color:#666">حذف (غیرفعال)</span>
    <?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
