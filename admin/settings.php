<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8">
<title>پنل تنظیمات</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light p-4">

<div class="container">
    <h2 class="mb-4">تنظیمات سامانه</h2>
    <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#general">عمومی</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#appearance">ظاهر</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sms">پیامک</a></li>
    </ul>

    <form id="settings-form" class="mt-3">
        <div class="tab-content p-3 bg-white border rounded">
            <!-- عمومی -->
            <div class="tab-pane fade show active" id="general">
                <div class="mb-3">
                    <label class="form-label">نام سایت</label>
                    <input type="text" class="form-control" name="site_name" value="<?= $settings['site_name'] ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">تعداد نمایش در هر صفحه</label>
                    <input type="number" class="form-control" name="items_per_page" value="<?= $settings['items_per_page'] ?>">
                </div>
            </div>

            <!-- ظاهر -->
            <div class="tab-pane fade" id="appearance">
                <div class="mb-3">
                    <label class="form-label">تم سایت</label>
                    <select class="form-select" name="theme">
                        <option value="light" <?= $settings['theme']=='light'?'selected':'' ?>>روشن</option>
                        <option value="dark" <?= $settings['theme']=='dark'?'selected':'' ?>>تیره</option>
                    </select>
                </div>
            </div>

            <!-- پیامک -->
            <div class="tab-pane fade" id="sms">
                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="sms_enabled" value="1" <?= $settings['sms_enabled']?'checked':'' ?>>
                        <label class="form-check-label">فعال‌سازی ارسال پیامک</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">کلید API پیامک</label>
                    <input type="text" class="form-control" name="sms_api_key" value="<?= $settings['sms_api_key'] ?>">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">ذخیره تنظیمات</button>
    </form>

    <div id="result" class="mt-3"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$('#settings-form').on('submit', function(e){
    e.preventDefault();
    $.post('save_settings.php', $(this).serialize(), function(res){
        if(res.status === 'success'){
            $('#result').html('<div class="alert alert-success">'+res.message+'</div>');
        } else {
            $('#result').html('<div class="alert alert-danger">خطا در ذخیره</div>');
        }
    }, 'json');
});
</script>
</body>
</html>
