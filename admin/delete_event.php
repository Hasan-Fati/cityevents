<?php
include 'admin_header.php';
include '../db.php';

$event_id = $_GET['id'] ?? null;

if ($event_id) {
    // جلب اسم الصورة قبل الحذف (اختياري)
    $stmt_image = $conn->prepare("SELECT image FROM events WHERE id = ?");
    $stmt_image->bind_param("i", $event_id);
    $stmt_image->execute();
    $result_image = $stmt_image->get_result();
    $image_to_delete = $result_image->fetch_assoc()['image'] ?? null;
    $stmt_image->close();

    // حذف الفعالية (CRUD - Delete)
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $event_id);

    if ($stmt->execute()) {
        // حذف ملف الصورة من الخادم (اختياري)
        if ($image_to_delete && file_exists("../" . $image_to_delete)) {
            unlink("../" . $image_to_delete);
        }

        // التوجيه مع رسالة نجاح
        $_SESSION['dashboard_message'] = 'تم حذف الفعالية بنجاح.';
        $_SESSION['dashboard_message_type'] = 'success';
    } else {
        // التوجيه مع رسالة خطأ
        $_SESSION['dashboard_message'] = 'حدث خطأ أثناء حذف الفعالية: ' . $conn->error;
        $_SESSION['dashboard_message_type'] = 'danger';
    }
    $stmt->close();
} else {
    // التوجيه إذا لم يتم تحديد ID
    $_SESSION['dashboard_message'] = 'لم يتم تحديد معرف الفعالية للحذف.';
    $_SESSION['dashboard_message_type'] = 'warning';
}

header("Location: dashboard.php");
exit;
