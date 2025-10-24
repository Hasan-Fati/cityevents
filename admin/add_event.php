<?php
include 'admin_header.php';
include '../db.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // جلب البيانات
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');
    $image = ''; // معالجة بسيطة للصورة

    // التحقق من الحقول المطلوبة
    if (empty($title) || empty($description) || empty($category) || empty($location) || empty($event_date)) {
        $message = 'الرجاء تعبئة جميع الحقول المطلوبة.';
        $message_type = 'danger';
    } else {
        // معالجة رفع الصورة (تحققات وأمان)
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                // تحويل مسار المجلد إلى مسار نظام الملفات المطلق بالنسبة لهذه الوحدة
                $upload_dir = __DIR__ . '/../assets/image/';
                // التأكد أن المجلد موجود
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                // تنظيف اسم الملف وإنشاء اسم فريد لتجنب الكتابة فوق الملفات
                $orig_name = basename($_FILES['image']['name']);
                $clean_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $orig_name);
                $ext = strtolower(pathinfo($clean_name, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                // حد الحجم الأقصى 5 ميغابايت
                $maxSize = 5 * 1024 * 1024;

                if (!in_array($ext, $allowed)) {
                    $message = 'نوع الملف غير مسموح. الرجاء رفع صورة (jpg, png, gif, webp).';
                    $message_type = 'warning';
                } elseif ($_FILES['image']['size'] > $maxSize) {
                    $message = 'حجم الصورة كبير جداً. الحد الأقصى 5 ميغابايت.';
                    $message_type = 'warning';
                } else {
                    $new_name = time() . '_' . bin2hex(random_bytes(4)) . '_' . $clean_name;
                    $target_file = $upload_dir . $new_name;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                        // المسار الذي سنخزّنه في قاعدة البيانات بالنسبة للموقع
                        $image = 'assets/image/' . $new_name;
                    } else {
                        $message = 'حدث خطأ أثناء نقل الصورة للخادم.';
                        $message_type = 'warning';
                    }
                }
            } else {
                $message = 'حدث خطأ أثناء رفع الصورة. رمز الخطأ: ' . $_FILES['image']['error'];
                $message_type = 'warning';
            }
        }

        // تحويل قيمة datetime-local من الشكل 2025-10-24T12:00 إلى صيغة MySQL (space)
        $event_date = str_replace('T', ' ', $event_date);

        // إدراج البيانات في قاعدة البيانات (CRUD - Create)
        $sql = "INSERT INTO events (title, description, category, location, event_date, image) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $message = 'خطأ في تجهيز الاستعلام: ' . $conn->error;
            $message_type = 'danger';
        } else {
            // ربط الوسائط وتنفيذ
            $stmt->bind_param("ssssss", $title, $description, $category, $location, $event_date, $image);
            if ($stmt->execute()) {
                $message = 'تمت إضافة الفعالية بنجاح.';
                $message_type = 'success';
                // يمكن التوجيه إلى لوحة التحكم
                // header("Location: dashboard.php"); exit;
            } else {
                $message = 'حدث خطأ أثناء إضافة الفعالية: ' . $stmt->error;
                $message_type = 'danger';
            }
            $stmt->close();
        }
    }
}
?>

<h1 class="mb-4">إضافة فعالية جديدة</h1>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST" action="add_event.php" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">عنوان الفعالية</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">وصف الفعالية</label>
            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">التصنيف</label>
            <select class="form-select" id="category" name="category" required>
                <option value="">اختر تصنيف</option>
                <option value="ثقافة">ثقافة</option>
                <option value="رياضة">رياضة</option>
                <option value="موسيقى">موسيقى</option>
                <option value="عائلي">عائلي</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="location" class="form-label">المكان</label>
            <input type="text" class="form-control" id="location" name="location" required>
        </div>
        <div class="mb-3">
            <label for="event_date" class="form-label">تاريخ ووقت الفعالية</label>
            <input type="datetime-local" class="form-control" id="event_date" name="event_date" required>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">صورة الفعالية</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">إضافة الفعالية</button>
        <a href="dashboard.php" class="btn btn-secondary">إلغاء</a>
    </form>
</div>

<?php include 'admin_footer.php'; ?>