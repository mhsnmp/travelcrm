<?php
require 'auth.php';
require 'db.php';
if (!is_admin()) { http_response_code(403); echo "دسترسی غیرمجاز"; exit; }

if (!isset($_GET['id'])) { header("Location: admin_users.php"); exit; }
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT id, username, role FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) { header("Location: admin_users.php"); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = in_array($_POST['role'], ['admin','user']) ? $_POST['role'] : 'user';
    $password = $_POST['password'];
    if ($password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET role=?, password=? WHERE id=?")->execute([$role, $hash, $id]);
    } else {
        $pdo->prepare("UPDATE users SET role=? WHERE id=?")->execute([$role, $id]);
    }
    header("Location: admin_users.php?msg=" . urlencode("کاربر ویرایش شد."));
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa">
<head><meta charset="utf-8"><title>ویرایش کاربر</title></head>
<body style="direction:rtl;padding:20px;font-family:sans-serif">
<h2>ویرایش کاربر: <?= htmlspecialchars($user['username']) ?></h2>
<?php if($err) echo "<p style='color:red'>$err</p>"; ?>
<form method="POST">
    <label>نقش:
        <select name="role">
            <option value="user" <?= $user['role']=='user'?'selected':'' ?>>کاربر</option>
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>مدیر</option>
        </select>
    </label><br><br>
    <label>ریست رمز عبور (در صورت خالی ماندن تغییری انجام نمی‌شود): <input name="password" type="password"></label><br><br>
    <button type="submit">ذخیره</button>
    <a href="admin_users.php">انصراف</a>
</form>
</body>
</html>
