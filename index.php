<?php include 'includes/header.php'; ?>
<?php 
// استعلام لجلب الفعاليات البارزة وأحدث الفعاليات
$featured_events = [];
$latest_events = [];

// استعلام لجلب الفعاليات البارزة (يمكن أن تكون حسب تصنيف/تاريخ)
$sql_featured = "SELECT id, title, description, category, location, event_date, image FROM events ORDER BY event_date ASC LIMIT 3";
$result_featured = $conn->query($sql_featured);
if ($result_featured && $result_featured->num_rows > 0) {
    while ($row = $result_featured->fetch_assoc()) {
        $featured_events[] = $row;
    }
}

// استعلام لجلب أحدث الفعاليات (لشبكة الصور)
$sql_latest = "SELECT id, title, description, category, location, event_date, image FROM events ORDER BY created_at DESC LIMIT 6";
$result_latest = $conn->query($sql_latest);
if ($result_latest && $result_latest->num_rows > 0) {
    while ($row = $result_latest->fetch_assoc()) {
        $latest_events[] = $row;
    }
}
?>

<div class="alert alert-info text-center" role="alert">
    **المشاركون في المشروع:** [اسم الطالب 1] - ID: [رقم ID 1] | [اسم الطالب 2] - ID: [رقم ID 2]
</div>

<h1 class="mb-4 text-center">اكتشف فعاليات مدينتك القادمة</h1>

<section id="featured-events" class="mb-5">
    <h2>فعاليات بارزة هذا الأسبوع</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($featured_events as $event): ?>
        <div class="col">
            <div class="card h-100 featured-event-card">
                <div class="event-card-image">
                    <img src="<?php echo htmlspecialchars($event['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['title']); ?>">
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                    <span class="badge bg-primary me-2"><?php echo htmlspecialchars($event['category']); ?></span>
                    <p class="card-text text-muted small mt-2">
                        <i class="bi bi-calendar"></i> <?php echo date('Y-m-d', strtotime($event['event_date'])); ?><br>
                        <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['location']); ?>
                    </p>
                    <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-info">التفاصيل</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="quick-categories" class="mb-5 text-center">
    <h2>استكشف حسب التصنيف</h2>
    <a href="events.php?category=ثقافة" class="btn btn-outline-secondary m-2">ثقافة</a>
    <a href="events.php?category=رياضة" class="btn btn-outline-secondary m-2">رياضة</a>
    <a href="events.php?category=موسيقى" class="btn btn-outline-secondary m-2">موسيقى</a>
    <a href="events.php?category=عائلي" class="btn btn-outline-secondary m-2">عائلي</a>
    <a href="events.php" class="btn btn-primary m-2">عرض الكل</a>
</section>

<section id="latest-events">
    <h2>أحدث الفعاليات المضافة</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($latest_events as $event): ?>
        <div class="col">
            <div class="card h-100">
                <div class="event-card-image">
                    <img src="<?php echo htmlspecialchars($event['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['title']); ?>">
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                    <span class="badge bg-secondary"><?php echo htmlspecialchars($event['category']); ?></span>
                    <p class="card-text small text-truncate mt-2"><?php echo htmlspecialchars(strip_tags($event['description'])); ?></p>
                    <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-sm">التفاصيل</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>