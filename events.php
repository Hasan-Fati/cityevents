<?php include 'includes/header.php'; ?>

<?php
$filter_date = $_GET['date'] ?? '';
$filter_category = $_GET['category'] ?? '';

// بناء استعلام SQL
$sql = "SELECT id, title, description, category, location, event_date, image FROM events WHERE 1=1";
$params = [];
$types = '';

if (!empty($filter_date)) {
    $sql .= " AND DATE(event_date) = ?";
    $params[] = $filter_date;
    $types .= 's';
}
if (!empty($filter_category)) {
    $sql .= " AND category = ?";
    $params[] = $filter_category;
    $types .= 's';
}

$sql .= " ORDER BY event_date ASC";

// تحضير وتنفيذ الاستعلام
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$all_events = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $all_events[] = $row;
    }
}
?>

<h1 class="mb-4">قائمة بكل الفعاليات</h1>

<div class="card mb-4 p-3 bg-light">
    <form method="GET" action="events.php" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="filter_date" class="form-label">فلترة حسب التاريخ:</label>
            <input type="date" class="form-control" id="filter_date" name="date" value="<?php echo htmlspecialchars($filter_date); ?>">
        </div>
        <div class="col-md-4">
            <label for="filter_category" class="form-label">فلترة حسب التصنيف:</label>
            <select class="form-select" id="filter_category" name="category">
                <option value="">كل التصنيفات</option>
                <option value="ثقافة" <?php echo ($filter_category == 'ثقافة') ? 'selected' : ''; ?>>ثقافة</option>
                <option value="رياضة" <?php echo ($filter_category == 'رياضة') ? 'selected' : ''; ?>>رياضة</option>
                <option value="موسيقى" <?php echo ($filter_category == 'موسيقى') ? 'selected' : ''; ?>>موسيقى</option>
                <option value="عائلي" <?php echo ($filter_category == 'عائلي') ? 'selected' : ''; ?>>عائلي</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">فلترة</button>
        </div>
        <div class="col-md-2">
            <a href="events.php" class="btn btn-secondary w-100">إلغاء الفلترة</a>
        </div>
    </form>
</div>

<div class="row row-cols-1 g-4">
    <?php if (count($all_events) > 0): ?>
        <?php foreach ($all_events as $event): ?>
            <div class="col">
                <div class="card shadow-sm">
                    <div class="row g-0">
                        <div class="col-md-4 event-card-image">
                            <img src="<?php echo htmlspecialchars($event['image']); ?>" class="img-fluid rounded-start" alt="<?php echo htmlspecialchars($event['title']); ?>">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                <p class="card-text">
                                    <span class="badge bg-info me-2"><?php echo htmlspecialchars($event['category']); ?></span>
                                    <small class="text-muted d-block">
                                        <i class="bi bi-calendar"></i> التاريخ: <?php echo date('Y-m-d H:i', strtotime($event['event_date'])); ?><br>
                                        <i class="bi bi-geo-alt"></i> المكان: <?php echo htmlspecialchars($event['location']); ?>
                                    </small>
                                </p>
                                <p class="card-text text-truncate"><?php echo htmlspecialchars(strip_tags($event['description'])); ?></p>
                                <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">التفاصيل</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning text-center">لا توجد فعاليات مطابقة لمعايير البحث.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>