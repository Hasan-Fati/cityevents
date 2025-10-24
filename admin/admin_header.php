<?php
// بدء الجلسة والتحقق من تسجيل الدخول (Sessions)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | دليل الفعاليات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">لوحة التحكم</a>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">إدارة الفعاليات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_event.php">إضافة فعالية</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link text-white-50">مرحباً، <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-sm btn-danger text-white ms-2" href="../index.php" target="_blank">عرض الموقع</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-sm btn-warning text-dark ms-2" href="logout.php">تسجيل الخروج</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <?php
        // إظهار رسائل من عمليات الحذف/الإضافة/التعديل السابقة
        if (isset($_SESSION['dashboard_message'])) {
            echo '<div class="alert alert-' . ($_SESSION['dashboard_message_type'] ?? 'info') . ' alert-dismissible fade show" role="alert">';
            echo htmlspecialchars($_SESSION['dashboard_message']);
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button></div>';
            unset($_SESSION['dashboard_message'], $_SESSION['dashboard_message_type']); // مسح الرسالة بعد عرضها
        }
        ?>