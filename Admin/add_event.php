<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once '../db.php';
$error = '';

$imagesDir = '../assets/img/';
$availableImages = [];

if (is_dir($imagesDir)) {
    $files = scandir($imagesDir);
    foreach ($files as $file) {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
            $availableImages[] = 'assets/img/' . $file;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']       ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $cat   = trim($_POST['category']    ?? '');
    $loc   = trim($_POST['location']    ?? '');
    $date  = trim($_POST['event_date']  ?? '');
    $time  = trim($_POST['event_time']  ?? '00:00');
    $image = trim($_POST['image']       ?? 'assets/img/img1.png');

    if (!$title || !$desc || !$cat || !$loc || !$date) {
        $error = 'يرجى تعبئة جميع الحقول المطلوبة.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO events (title,description,category,location,event_date,event_time,image)
             VALUES (?,?,?,?,?,?,?)"
        );
        $stmt->execute([$title, $desc, $cat, $loc, $date, $time ?: '00:00:00', $image ?: 'assets/img/img1.png']);
        $_SESSION['msg']     = '✅ تمت إضافة الفعالية بنجاح!';
        $_SESSION['msgType'] = 'success';
        header('Location: dashboard.php');
        exit;
    }
}

$categories = ['ثقافية', 'اجتماعية', 'تعليمية', 'ترفيهية', 'موسيقية', 'برمجية'];
$categoriesEn = ['Cultural', 'Social', 'Educational', 'Entertainment', 'Musical', 'Tech'];

$locations = [
    'Google Meet',
    'Zoom',
    'Microsoft Teams',
    'Kafu Games'
];
$locationsEn = [
    'Virtual University - Main Campus',
    'Zoom Platform (Online)',
    'Grand Conference Hall',
    'Faculty of Science Auditorium'
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-ar="إضافة فعالية" data-en="Add Event">إضافة فعالية</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>

<div class="topbar">
  <h1>➕ <span data-ar="إضافة فعالية جديدة" data-en="Add New Event">إضافة فعالية جديدة</span></h1>
  <a href="dashboard.php" class="btn btn-sm"
     style="background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.3);">
    ← <span data-ar="العودة" data-en="Back">العودة</span>
  </a>
</div>

<div class="container py-4" style="max-width:720px;">

  <?php if ($error): ?>
  <div class="alert alert-danger" style="border-radius:12px;">
    ⚠️ <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <div class="row g-3">

        <div class="col-md-12">
          <label class="form-label" data-ar="العنوان *" data-en="Title *">العنوان *</label>
          <input type="text" name="title" class="form-control"
                 value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required
                 placeholder="عنوان الفعالية"
                 data-ar-placeholder="عنوان الفعالية"
                 data-en-placeholder="Event title">
        </div>

        <div class="col-md-6">
          <label class="form-label" data-ar="التصنيف *" data-en="Category *">التصنيف *</label>
          <select name="category" class="form-select" required>
            <option value="" data-ar="اختر التصنيف..." data-en="Choose category...">اختر التصنيف...</option>
            <?php foreach ($categories as $i => $c): ?>
            <option value="<?= $c ?>"
                    <?= (($_POST['category'] ?? '') === $c) ? 'selected' : '' ?>
                    data-ar="<?= $c ?>" data-en="<?= $categoriesEn[$i] ?>">
              <?= $c ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label" data-ar="الموقع *" data-en="Location *">الموقع *</label>
          <select name="location" class="form-select" required>
            <option value="" data-ar="اختر الموقع..." data-en="Choose location...">اختر الموقع...</option>
            <?php foreach ($locations as $i => $loc): ?>
            <option value="<?= htmlspecialchars($loc) ?>"
                    <?= (($_POST['location'] ?? '') === $loc) ? 'selected' : '' ?>
                    data-ar="<?= htmlspecialchars($loc) ?>" data-en="<?= htmlspecialchars($locationsEn[$i]) ?>">
              <?= htmlspecialchars($loc) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12">
          <label class="form-label" data-ar="الوصف *" data-en="Description *">الوصف *</label>
          <textarea name="description" class="form-control" rows="4" required
                    placeholder="وصف تفصيلي للفعالية"
                    data-ar-placeholder="وصف تفصيلي للفعالية"
                    data-en-placeholder="Detailed event description"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="col-md-6">
          <label class="form-label" data-ar="التاريخ *" data-en="Date *">التاريخ *</label>
          <input type="date" name="event_date" class="form-control"
                 value="<?= htmlspecialchars($_POST['event_date'] ?? '') ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label" data-ar="الوقت" data-en="Time">الوقت</label>
          <input type="time" name="event_time" class="form-control"
                 value="<?= htmlspecialchars($_POST['event_time'] ?? '') ?>">
        </div>

        <div class="col-md-12">
          <label class="form-label" data-ar="صورة الفعالية" data-en="Event Image">صورة الفعالية</label>
          <select name="image" id="imageSelect" class="form-select">
            <option value="assets/img/img1.png" <?= (($_POST['image'] ?? '') === 'assets/img/img1.png') ? 'selected' : '' ?>>
              🖼️ الصورة الافتراضية (img1.png)
            </option>
            <?php foreach ($availableImages as $img): ?>
              <?php if ($img !== 'assets/img/img1.png'): ?>
              <option value="<?= htmlspecialchars($img) ?>"
                      <?= (($_POST['image'] ?? '') === $img) ? 'selected' : '' ?>>
                📷 <?= basename($img) ?>
              </option>
              <?php endif; ?>
            <?php endforeach; ?>
          </select>
          <div class="form-text mt-2" data-ar="اختر صورة من القائمة المنسدلة" data-en="Choose an image from the dropdown list">
            اختر صورة من القائمة المنسدلة
          </div>
          <div id="imagePreviewContainer" style="margin-top: 12px;">
            <img id="imagePreview" class="image-preview" src="../assets/img/img1.png" alt="Preview" style="max-width: 150px;">
          </div>
        </div>

        <div class="col-12 d-flex gap-2 mt-3">
          <button type="submit" class="btn btn-primary px-4 py-2">
            💾 <span data-ar="حفظ الفعالية" data-en="Save Event">حفظ الفعالية</span>
          </button>
          <a href="dashboard.php" class="btn btn-outline-secondary px-4 py-2">
            <span data-ar="إلغاء" data-en="Cancel">إلغاء</span>
          </a>
        </div>

      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/main.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const imageSelect = document.getElementById("imageSelect");
    const imagePreview = document.getElementById("imagePreview");
    
    function updateImagePreview() {
        const selectedValue = imageSelect.value;
        if (selectedValue) {
            let imagePath = '../' + selectedValue;
            imagePreview.src = imagePath;
            imagePreview.onerror = function() {
                this.src = '../assets/img/img1.png';
            };
        } else {
            imagePreview.src = '../assets/img/img1.png';
        }
    }
    
    if (imageSelect) {
        imageSelect.addEventListener("change", updateImagePreview);
        updateImagePreview();
    }
});
</script>
</body>
</html>