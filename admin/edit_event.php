<?php
include 'admin_header.php';
include '../db.php';

$event_id = $_GET['id'] ?? null;
$event = null;
$message = '';
$message_type = '';

// جلب بيانات الفعالية الحالية (Read)
if ($event_id) {
    $stmt = $conn->prepare("SELECT id, title, description, category, location, event_date, image FROM events WHERE id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $event = $result->fetch_assoc();
    }
}

// معالجة نموذج التعديل (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $event_id) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');
    $current_image = $_POST['current_image'] ?? '';
    $new_image = $current_image;

    if (empty($title) || empty($description) || empty($category) || empty($location) || empty($event_date)) {
        $message = 'الرجاء تعبئة جميع الحقول المطلوبة.';
        $message_type = 'danger';
    } else {
        // معالجة رفع الصورة الجديدة (محسّنة وآمنة)
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = __DIR__ . '/../assets/image/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $orig_name = basename($_FILES['image']['name']);
                $clean_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $orig_name);
                $ext = strtolower(pathinfo($clean_name, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $maxSize = 5 * 1024 * 1024;

                if (!in_array($ext, $allowed)) {
                    $message = 'نوع الملف غير مسموح. الرجاء رفع صورة (jpg, png, gif, webp).';
                    $message_type = 'warning';
                    $new_image = $current_image;
                } elseif ($_FILES['image']['size'] > $maxSize) {
                    $message = 'حجم الصورة كبير جداً. الحد الأقصى 5 ميغابايت.';
                    $message_type = 'warning';
                    $new_image = $current_image;
                } else {
                    $new_name = time() . '_' . bin2hex(random_bytes(4)) . '_' . $clean_name;
                    $target_file = $upload_dir . $new_name;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                        $new_image = 'assets/image/' . $new_name;
                        // حاول حذف الصورة القديمة إن كانت موجودة ولم تكن نفس المسار
                        if ($current_image && file_exists(__DIR__ . '/../' . $current_image) && $current_image !== $new_image) {
                            @unlink(__DIR__ . '/../' . $current_image);
                        }
                    } else {
                        $message = 'حدث خطأ أثناء نقل الصورة الجديدة.';
                        $message_type = 'warning';
                        $new_image = $current_image;
                    }
                }
            } else {
                $message = 'حدث خطأ أثناء رفع الصورة. رمز الخطأ: ' . $_FILES['image']['error'];
                $message_type = 'warning';
                $new_image = $current_image;
            }
        }

        $sql = "UPDATE events SET title = ?, description = ?, category = ?, location = ?, event_date = ?, image = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $title, $description, $category, $location, $event_date, $new_image, $event_id);

        if ($stmt->execute()) {
            $message = 'تم تعديل الفعالية بنجاح.';
            $message_type = 'success';
            // تحديث بيانات الـ event بعد التعديل
            $event['title'] = $title;
            $event['description'] = $description;
            $event['category'] = $category;
            $event['location'] = $location;
            $event['event_date'] = $event_date;
            $event['image'] = $new_image;
        } else {
            $message = 'حدث خطأ أثناء تعديل الفعالية: ' . $conn->error;
            $message_type = 'danger';
        }
    }
}

if (!$event) {
    echo '<div class="alert alert-danger text-center">عفواً، لم يتم العثور على الفعالية للتعديل.</div>';
    include 'admin_footer.php';
    exit;
}
?>

<h1 class="mb-4">تعديل فعالية: <?php echo htmlspecialchars($event['title']); ?></h1>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST" action="edit_event.php?id=<?php echo $event['id']; ?>" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">عنوان الفعالية</label>
            <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">وصف الفعالية</label>
            <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($event['description']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">التصنيف</label>
            <select class="form-select" id="category" name="category" required>
                <option value="">اختر تصنيف</option>
                <option value="ثقافة" <?php echo ($event['category'] == 'ثقافة') ? 'selected' : ''; ?>>ثقافة</option>
                <option value="رياضة" <?php echo ($event['category'] == 'رياضة') ? 'selected' : ''; ?>>رياضة</option>
                <option value="موسيقى" <?php echo ($event['category'] == 'موسيقى') ? 'selected' : ''; ?>>موسيقى</option>
                <option value="عائلي" <?php echo ($event['category'] == 'عائلي') ? 'selected' : ''; ?>>عائلي</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="location" class="form-label">المكان</label>
            <input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($event['location']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="event_date" class="form-label">تاريخ ووقت الفعالية</label>
            <input type="datetime-local" class="form-control" id="event_date" name="event_date" value="<?php echo date('Y-m-d\TH:i', strtotime($event['event_date'])); ?>" required>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">صورة الفعالية الحالية</label>
            <?php if ($event['image']): ?>
                <div class="mb-2">
                    <img src="../<?php echo htmlspecialchars($event['image']); ?>" alt="الصورة الحالية" style="max-width: 150px; height: auto;">
                    <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($event['image']); ?>">
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <small class="text-muted">اترك الحقل فارغاً للإبقاء على الصورة الحالية.</small>
        </div>

        <button type="submit" class="btn btn-primary">تعديل الفعالية</button>
        <a href="dashboard.php" class="btn btn-secondary">إلغاء</a>
    </form>
</div>

<?php include 'admin_footer.php'; ?>