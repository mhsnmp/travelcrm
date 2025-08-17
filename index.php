<?php
require __DIR__ . '/vendor/autoload.php';  // بارگذاری Composer autoload
use Morilog\Jalali\Jalalian;

function convertToJalali($datetime) {
    if (!$datetime) return '';

    if (preg_match('/^\d{4}\/\d{1,2}\/\d{1,2}$/', $datetime)) {
        $parts = explode('/', $datetime);
        $year = (int)$parts[0];
        if ($year >= 1000 && $year <= 3000) {
            return $datetime;
        } else {
            return '';
        }
    }

    try {
        $dt = new DateTime($datetime);
        $jalali = Jalalian::fromDateTime($dt);
        return $jalali->format('Y/m/d');
    } catch (Exception $e) {
        return '';
    }
}

session_start();
require __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$customer = null;
$tours = [];
$calls = [];
$notes = [];

$stmtNotes = $pdo->prepare("SELECT * FROM user_notes WHERE user_id = ? ORDER BY created_at DESC");
$stmtNotes->execute([$_SESSION['user_id']]);
$notes = $stmtNotes->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['phone'])) {
    $phone = trim($_POST['phone']);

    $stmt = $pdo->prepare("
        SELECT c.*, CONCAT(u.first_name, ' ', u.last_name) AS tour_seller_name
        FROM customers c
        LEFT JOIN users u ON u.id = c.tour_seller_id
        WHERE c.phone = ?
        LIMIT 1
    ");
    $stmt->execute([$phone]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($customer) {
        $toursStmt = $pdo->prepare("SELECT * FROM tours WHERE customer_id = ?");
        $toursStmt->execute([$customer['id']]);
        $tours = $toursStmt->fetchAll(PDO::FETCH_ASSOC);

        $callsStmt = $pdo->prepare("
            SELECT cl.*, CONCAT(u.first_name, ' ', u.last_name) AS answered_by_name
            FROM calls cl
            LEFT JOIN users u ON u.id = cl.answered_by
            WHERE cl.customer_id = ?
            ORDER BY cl.call_date DESC
        ");
        $callsStmt->execute([$customer['id']]);
        $calls = $callsStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>داشبورد آژانس مسافرتی</title>
<link rel="stylesheet" href="public/css/style.css">
<link rel="stylesheet" href="public/css/header.css">

<style>
  body { font-family: Tahoma, sans-serif; direction: rtl; background: #F1F4F7; margin: 0; padding: 0; }
  
  .container { display: flex; max-width: 95%; margin: 20px auto; gap: 20px; }
  aside.sidebar { width: 300px; background: white; padding: 15px; border-radius: 5px;  }
  main.content { flex-grow: 1; background: white; padding: 15px; border-radius: 5px; }
  h2, h3, h4 { margin-top: 0; }

  form textarea { width: 100%; height: 80px; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; resize: vertical; }
  form input[type="text"], form input[type="number"], form input[type="date"], form input[type="email"], form select {
    padding: 7px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; height: 50px;
    width: 25%;
  }
  form button { background: #003366; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
  form button:hover { background: #0055a5; }

  table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
  table th, table td { border: 1px solid #ccc; padding: 8px; text-align: center; }
  table th { background: #052297; font-size:14px }

  .note { background: #f0f8ff; padding: 10px; margin-bottom: 10px; border-radius: 4px; position: relative; }
  .note a { font-size: 0.9em; }

  /* بخش اطلاعات مشتری و دکمه ویرایش */
  .customer-info {
    background: #e3f2fd;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
    position: relative;
  }
  .customer-info button.edit-btn {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #0288d1;
    border: none;
    color: white;
    padding: 7px 12px;
    border-radius: 4px;
    cursor: pointer;
  }
  .customer-info button.edit-btn:hover {
    background: #026fa1;
  }

  /* بخش دو ستونه تماس‌ها و تورها */
  .two-columns {
    display: flex;
    gap: 20px;
    margin-top:10px;
    margin-bottom: 20px;
  }
  .two-columns > div {
    flex: 1;
    background: #fff;
    padding: 15px;
    border-radius: 5px;
    border: 2px #d1d1d1ff solid;
  }

  /* فرم‌های کنار هم */
  .side-by-side-forms {
    display: flex;
    gap: 20px;
  }
  .side-by-side-forms form {
    flex: 1;
    background: #fff;
        border: 2px solid #d1d1d1;
    padding: 15px;
    border-radius: 5px;
  }
  .customer-info-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 3 ستون مساوی */
  gap: 10px 20px;
  background: #fff;
  padding: 15px;
  border-radius: 6px;
  border:2px #d1d1d1ff solid;
  color: #444;
  font-weight: bold;
}

.customer-info-grid .label {
  background: #052297;
  padding: 10px;
  text-align: center;
  color:#fff;
  font-size:14px;
  border-radius: 4px;
}

.customer-info-grid .value {
  background: #e7f0ff;
  padding: 10px;
  text-align: center;
  border-radius: 4px;
  font-weight: normal;
  color: #222;
}

/* اگر بخواهید ردیف‌ها هم کمی ارتفاع داشته باشند: */
.customer-info-grid > div {
  min-height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.left-column{
  width: 250px;
}
.box {
    background: #fff;
    border-radius: 20px;
    min-height: 200px;
    padding: 15px;
    margin-bottom: 10px;
}
</style>
</head>
<body>

<header>
  <div class="logo">آژانس مسافرتی</div>
  <nav>
    <a href="customer/add_customer.php">مخاطبین</a>
    <a href="customer/add_tour.php">ثبت خرید تور</a>
    <a href="customer/add_call.php">افزودن تماس</a>
    <a href="admin/report.php">گزارش گیری</a>
    <a href="auth/logout.php">خروج</a>
  </nav>
</header>

<div class="container">

  <aside class="sidebar">
    <h3>پلنر - یادداشت‌ها</h3>
    <form method="POST" action="save_note.php">
      <textarea name="note" placeholder="یادداشت جدید بنویسید..." required></textarea>
      <button type="submit">ثبت یادداشت</button>
    </form>

    <?php if (count($notes) > 0): ?>
      <?php foreach ($notes as $note): ?>
        <div class="note">
          <?= htmlspecialchars($note['note']) ?>
          <a href="?delete_note_id=<?= $note['id'] ?>"
             onclick="return confirm('آیا مطمئن هستید می‌خواهید این یادداشت حذف شود؟')"
             style="color:red; float:left; margin-left:10px;">حذف</a>
          <br>
          <small><?= convertToJalali($note['created_at']) ?></small>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>هیچ یادداشتی وجود ندارد.</p>
    <?php endif; ?>
  </aside>

  <main class="content">
    <h2>جستجوی مشتری</h2>
    <form method="POST" class="search-form">
      <input type="text" name="phone" placeholder="شماره تلفن مشتری"  required value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
      <button type="submit">جستجو</button>
    </form>

   <?php if ($customer): ?>

  <div id="customer-info-grid" class="customer-info-grid">
    <div class="label">نام</div>
<div class="value"><?= htmlspecialchars($customer['first_name'] ?? '-') ?></div>

<div class="label">نام خانوادگی</div>
<div class="value"><?= htmlspecialchars($customer['last_name'] ?? '-') ?></div>
  <div class="label">ایمیل</div>
  <div class="value"><?= htmlspecialchars($customer['email'] ?? '-') ?></div>

  <div class="label">فروشنده تور</div>
  <div class="value"><?= htmlspecialchars($customer['tour_seller_name'] ?? '-') ?></div>

  <div class="label">شماره تماس اصلی</div>
  <div class="value"><?= htmlspecialchars($customer['phone'] ?? '-') ?></div>

  <div class="label">شماره تماس دوم</div>
  <div class="value"><?= htmlspecialchars($customer['phone2'] ?? '-') ?></div>

  <div class="label">شماره تماس سوم</div>
  <div class="value"><?= htmlspecialchars($customer['phone3'] ?? '-') ?></div>

  <div class="label">آیدی اینستاگرام</div>
  <div class="value"><?= htmlspecialchars($customer['instagram_id'] ?? '-') ?></div>

  <div class="label">آیدی تلگرام</div>
  <div class="value"><?= htmlspecialchars($customer['telegram_id'] ?? '-') ?></div>

  <div class="label">کد ملی</div>
  <div class="value"><?= htmlspecialchars($customer['national_code'] ?? '-') ?></div>

  <div class="label">تاریخ تولد</div>
  <div class="value"><?= htmlspecialchars($customer['birth_date'] ?? '-') ?></div>

  <div class="label">جنسیت</div>
  <div class="value"><?= isset($customer['gender']) ? ($customer['gender'] === 'male' ? 'مرد' : ($customer['gender'] === 'female' ? 'زن' : '-')) : '-' ?></div>

  <div class="label">وضعیت تأهل</div>
  <div class="value"><?= isset($customer['marital_status']) ? ($customer['marital_status'] === 'single' ? 'مجرد' : ($customer['marital_status'] === 'married' ? 'متأهل' : '-')) : '-' ?></div>


  </div>
<button id="edit-customer-btn" class="edit-btn">ویرایش اطلاعات</button>

    <!-- فرم ویرایش مخفی -->
    <form id="edit-customer-form" method="POST" action="customer/edit_customer.php" style="display:none; margin-top:20px;">
      <input type="hidden" name="customer_id" value="<?= htmlspecialchars($customer['id']) ?>">

      <input type="text" name="first_name" placeholder="نام" required value="<?= htmlspecialchars($customer['first_name'] ?? '') ?>">
      <input type="text" name="last_name" placeholder="نام خانوادگی" required value="<?= htmlspecialchars($customer['last_name'] ?? '') ?>">

      <input type="email" name="email" placeholder="ایمیل" value="<?= htmlspecialchars($customer['email'] ?? '') ?>">

      <input type="text" name="instagram_id" placeholder="آیدی اینستاگرام" value="<?= htmlspecialchars($customer['instagram_id'] ?? '') ?>">
      <input type="text" name="telegram_id" placeholder="آیدی تلگرام" value="<?= htmlspecialchars($customer['telegram_id'] ?? '') ?>">

      <input type="text" name="phone" placeholder="شماره تماس اصلی" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>" required>
      <input type="text" name="phone2" placeholder="شماره تماس دوم" value="<?= htmlspecialchars($customer['phone2'] ?? '') ?>">
      <input type="text" name="phone3" placeholder="شماره تماس سوم" value="<?= htmlspecialchars($customer['phone3'] ?? '') ?>">

      <input type="text" name="national_code" placeholder="کد ملی" value="<?= htmlspecialchars($customer['national_code'] ?? '') ?>">

      <input type="date" name="birth_date" value="<?= htmlspecialchars($customer['birth_date'] ?? '') ?>">

      <select name="gender">
        <option value="" <?= empty($customer['gender']) ? 'selected' : '' ?>>انتخاب کنید</option>
        <option value="male" <?= (isset($customer['gender']) && $customer['gender'] === 'male') ? 'selected' : '' ?>>مرد</option>
        <option value="female" <?= (isset($customer['gender']) && $customer['gender'] === 'female') ? 'selected' : '' ?>>زن</option>
      </select>

      <select name="marital_status">
        <option value="" <?= empty($customer['marital_status']) ? 'selected' : '' ?>>انتخاب کنید</option>
        <option value="single" <?= (isset($customer['marital_status']) && $customer['marital_status'] === 'single') ? 'selected' : '' ?>>مجرد</option>
        <option value="married" <?= (isset($customer['marital_status']) && $customer['marital_status'] === 'married') ? 'selected' : '' ?>>متأهل</option>
      </select>

      <button type="submit">ذخیره تغییرات</button>
<button type="button" id="cancel-edit-btn" onclick="document.getElementById('edit-customer-form').style.display='none'; document.getElementById('customer-info-grid').style.display='grid'; document.getElementById('edit-customer-btn').style.display='inline-block';">انصراف</button>
    </form>


      <div class="two-columns">
        <div>
          <h4>تماس‌ها</h4>
          <?php if (count($calls) > 0): ?>
            <table>
              <thead>
                <tr>
                  <th>تاریخ</th>
                  <th>علت</th>
                  <th>پاسخ‌دهنده</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($calls as $call): ?>
                  <tr>
                    <td><?= convertToJalali($call['call_date']) ?></td>
                    <td><?= htmlspecialchars($call['reason']) ?></td>
                    <td><?= htmlspecialchars($call['answered_by_name'] ?? '---') ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php else: ?>
            <p>هیچ تماسی ثبت نشده است.</p>
          <?php endif; ?>
        </div>

        <div>
          <h4>تورهای خریداری شده</h4>
          <?php if (count($tours) > 0): ?>
            <table>
              <thead>
                <tr>
                  <th>نام تور</th>
                  <th>مبلغ</th>
                  <th>تاریخ</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($tours as $tour): ?>
                  <tr>
                    <td><?= htmlspecialchars($tour['tour_name']) ?></td>
                    <td><?= number_format($tour['price']) ?> تومان</td>
                    <td><?= convertToJalali($tour['date']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php else: ?>
            <p>هیچ توری ثبت نشده است.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="side-by-side-forms">
        <form method="POST" action="customer/save_call.php" class="info-form">
          <h4>ثبت تماس جدید</h4>
          <input type="hidden" name="customer_id" value="<?= htmlspecialchars($customer['id']) ?>">
          <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
          <input type="text" name="reason" placeholder="علت تماس" required>
          <button type="submit">ثبت</button>
        </form>

        <form method="POST" action="customer/save_tour.php" class="info-form">
          <h4>ثبت خرید تور</h4>
          <input type="hidden" name="customer_id" value="<?= htmlspecialchars($customer['id']) ?>">
          <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
          <input type="text" name="tour_name" placeholder="نام تور" required>
          <input type="number" name="price" placeholder="مبلغ" required>
          <input type="date" name="date" required>
          <button type="submit">ثبت</button>
        </form>
      </div>

    <?php elseif (isset($_POST['phone'])): ?>

      <h3>افزودن مشتری جدید</h3>
      <form method="POST" action="customer/add_customer.php" class="info-form">
        <input type="hidden" name="phone" value="<?= htmlspecialchars($_POST['phone']) ?>">

        <input type="text" name="first_name" placeholder="نام" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
        <input type="text" name="last_name" placeholder="نام خانوادگی" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">

        <input type="date" name="birth_date" value="<?= htmlspecialchars($_POST['birth_date'] ?? '') ?>">

        <select name="gender">
          <option value="" <?= empty($_POST['gender']) ? 'selected' : '' ?>>جنسیت</option>
          <option value="male" <?= (($_POST['gender'] ?? '') === 'male') ? 'selected' : '' ?>>مرد</option>
          <option value="female" <?= (($_POST['gender'] ?? '') === 'female') ? 'selected' : '' ?>>زن</option>
        </select>

        <input type="email" name="email" placeholder="ایمیل (اختیاری)" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <input type="text" name="instagram_id" placeholder="آیدی اینستاگرام (اختیاری)" value="<?= htmlspecialchars($_POST['instagram_id'] ?? '') ?>">
        <input type="text" name="telegram_id" placeholder="آیدی تلگرام (اختیاری)" value="<?= htmlspecialchars($_POST['telegram_id'] ?? '') ?>">
        <input type="text" name="phone2" placeholder="شماره تماس دوم (اختیاری)" value="<?= htmlspecialchars($_POST['phone2'] ?? '') ?>">
        <input type="text" name="phone3" placeholder="شماره تماس سوم (اختیاری)" value="<?= htmlspecialchars($_POST['phone3'] ?? '') ?>">
        <input type="text" name="national_code" placeholder="کد ملی (اختیاری)" value="<?= htmlspecialchars($_POST['national_code'] ?? '') ?>">

        <select name="marital_status">
          <option value="" <?= empty($_POST['marital_status']) ? 'selected' : '' ?>>وضعیت تاهل</option>
          <option value="single" <?= (($_POST['marital_status'] ?? '') === 'single') ? 'selected' : '' ?>>مجرد</option>
          <option value="married" <?= (($_POST['marital_status'] ?? '') === 'married') ? 'selected' : '' ?>>متأهل</option>
        </select>
        <button type="submit">افزودن مشتری</button>
      </form>

    <?php endif; ?>

  </main>
 <aside class="left-column">
   <div class="box">
        <h4>تقویم</h4>
        <div id="shamsi-calendar" style="text-align:center;"></div>
    </div>
<div class="box">
        <h4>تقویم</h4>
        <div id="shamsi-calendar" style="text-align:center;"></div>
    </div>   
     <div class="box">
        <h4>قیمت ارز</h4>
        <tgju
	type="market-overview"
	items="523796,523798"
	columns="dot"
	token="webservice"
></tgju>
<script src="https://api.tgju.org/v1/widget/v2" defer></script>
    </div>
  </aside>
</div>

</body>
</html>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const editBtn = document.getElementById('edit-customer-btn');
  const cancelBtn = document.getElementById('cancel-edit-btn');
  const grid = document.getElementById('customer-info-grid');
  const form = document.getElementById('edit-customer-form');

  editBtn.addEventListener('click', function() {
    grid.style.display = 'none';
    form.style.display = 'block';
    editBtn.style.display = 'none';
  });

  cancelBtn.addEventListener('click', function() {
    grid.style.display = 'grid';
    form.style.display = 'none';
    editBtn.style.display = 'inline-block';
  });
});

</script>

<script>
// تابع تبدیل میلادی به شمسی
function toJalali(gy, gm, gd){
    var g_d_m=[0,31,59,90,120,151,181,212,243,273,304,334];
    var gy2=(gm>2)?(gy+1):gy;
    var days=355666+(365*gy)+Math.floor((gy2+3)/4)-Math.floor((gy2+99)/100)+Math.floor((gy2+399)/400)+gd+g_d_m[gm-1];
    var jy=-1595+(33*Math.floor(days/12053));
    days%=12053;
    jy+=4*Math.floor(days/1461);
    days%=1461;
    if(days>365){
        jy+=Math.floor((days-1)/365);
        days=(days-1)%365;
    }
    var jm,jd;
    if(days<186){
        jm=1+Math.floor(days/31);
        jd=1+(days%31);
    }else{
        jm=7+Math.floor((days-186)/30);
        jd=1+((days-186)%30);
    }
    return [jy,jm,jd];
}

// تابع ساخت تقویم
function renderShamsiCalendar(){
    var today = new Date();
    var gy = today.getFullYear();
    var gm = today.getMonth()+1;
    var gd = today.getDate();

    var jToday = toJalali(gy, gm, gd);
    var jy = jToday[0], jm = jToday[1], jd = jToday[2];

    // تعداد روزهای ماه
    var daysInMonth = (jm<=6)?31:((jm<=11)?30:29);

    // روز هفته اولین روز ماه شمسی
    var firstDay = toJalali(gy, gm, 1);
    var firstDate = new Date(gy, gm-1, 1);
    var firstDayWeek = firstDate.getDay(); // 0 = یکشنبه میلادی
    firstDayWeek = (firstDayWeek + 1) % 7; // شنبه = 0

    var weekdays = ['ش','ی','د','س','چ','پ','ج'];
    var html = '<table><tr>';
    for(var i=0;i<7;i++){ html+='<th>'+weekdays[i]+'</th>'; }
    html+='</tr><tr>';

    for(var i=0;i<firstDayWeek;i++) html+='<td></td>';

    for(var day=1; day<=daysInMonth; day++){
        var className = (day===jd) ? 'today' : '';
        html+='<td class="'+className+'">'+day+'</td>';
        if((day + firstDayWeek) % 7 === 0) html+='</tr><tr>';
    }

    html+='</tr></table>';
    document.getElementById('shamsi-calendar').innerHTML = html;
}

renderShamsiCalendar();
</script>
