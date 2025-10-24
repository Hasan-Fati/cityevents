<?php
// تضمين ملف الرأس والتحقق من تسجيل الدخول
include 'admin_header.php'; // سننشئ هذا الملف للتحقق من الجلسة
include '../db.php';

// جلب قائمة الفعاليات
$sql = "SELECT id, title, category, location, event_date, created_at FROM events ORDER BY event_date DESC";
$result = $conn->query($sql);
$events = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}
?>

<h1 class="mb-4">لوحة التحكم - إدارة الفعاليات</h1>

<a href="add_event.php" class="btn btn-success mb-3">
    <i class="bi bi-plus-circle"></i> إضافة فعالية جديدة
</a>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#ID</th>
                <th>العنوان</th>
                <th>التصنيف</th>
                <th>المكان</th>
                <th>تاريخ الفعالية</th>
                <th>تاريخ الإضافة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($events) > 0): ?>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo $event['id']; ?></td>
                        <td><?php echo htmlspecialchars($event['title']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($event['category']); ?></span></td>
                        <td><?php echo htmlspecialchars($event['location']); ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($event['event_date'])); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($event['created_at'])); ?></td>
                        <td>
                            <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-info me-2">تعديل</a>
                            <a href="delete_event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الفعالية؟')">حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">لا توجد فعاليات مسجلة بعد.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'admin_footer.php'; ?>