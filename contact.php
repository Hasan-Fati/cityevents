<?php include 'includes/header.php'; ?>

<?php
$status_message = '';
$status_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // معالجة النموذج (يجب إضافة التحقق من الصحة هنا)
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // تحقق PHP (إضافة إلى تحقق JavaScript)
    if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status_message = 'الرجاء تعبئة جميع الحقول المطلوبة والتأكد من صحة صيغة البريد الإلكتروني.';
        $status_type = 'danger'; // إظهار رسالة خطأ باستخدام Bootstrap Alerts
    } else {
        // هنا يتم إرسال البريد الإلكتروني أو تخزينه في قاعدة البيانات
        // لغرض المشروع: نفترض أنه تم الإرسال بنجاح
        $status_message = 'شكراً لك! تم استلام رسالتك بنجاح وسنتواصل معك قريباً.';
        $status_type = 'success'; // إظهار رسالة نجاح باستخدام Bootstrap Alerts
    }
}
?>

<h1 class="mb-4">اتصل بنا</h1>

<?php if ($status_message): ?>
    <div class="alert alert-<?php echo $status_type; ?> alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($status_message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-7">
        <div class="card p-4 shadow-sm">
            <form id="contactForm" method="POST" action="contact.php" novalidate>
                <div class="mb-3">
                    <label for="name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">الرسالة <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">إرسال الرسالة</button>
            </form>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card p-4 h-100">
            <h5 class="card-title">معلومات تواصل إضافية</h5>
            <ul class="list-unstyled">
                <li><i class="bi bi-envelope-fill me-2"></i>Gmail : info@cityevents.com</li>
                <li><i class="bi bi-phone-fill me-2"></i>Phone : +963 12 348 678 89  </li>
            </ul>
            <h5 class="card-title mt-3">تابعونا على وسائل التواصل</h5>
            <div>
                <a href="#" class="btn btn-outline-primary me-2"><i class="fa-brands fa-facebook"></i> فيسبوك</a>
                <a href="#" class="btn btn-outline-info me-2"><i class="fa-brands fa-twitter"></i> تويتر</a>
                <a href="#" class="btn btn-outline-danger"><i class="fa-brands fa-instagram"></i> إنستغرام</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>