<?php include 'includes/header.php'; ?>

<?php
$event_id = $_GET['id'] ?? null;
$event = null;

if ($event_id) {
    // جلب تفاصيل الفعالية
    $sql = "SELECT id, title, description, category, location, event_date, image FROM events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $event = $result->fetch_assoc();
    }

    // جلب "فعاليات ذات صلة" (حسب التصنيف)
    $related_events = [];
    if ($event) {
        $sql_related = "SELECT id, title, image, event_date FROM events WHERE category = ? AND id != ? LIMIT 3";
        $stmt_related = $conn->prepare($sql_related);
        $stmt_related->bind_param("si", $event['category'], $event['id']);
        $stmt_related->execute();
        $result_related = $stmt_related->get_result();
        while ($row = $result_related->fetch_assoc()) {
            $related_events[] = $row;
        }
    }
}

if (!$event) {
    echo '<div class="alert alert-danger text-center">عفواً، لم يتم العثور على الفعالية المطلوبة.</div>';
    include 'includes/footer.php';
    exit;
}
?>

<h1 class="mb-4"><?php echo htmlspecialchars($event['title']); ?></h1>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <img src="<?php echo htmlspecialchars($event['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['title']); ?>" style="max-height: 400px; object-fit: cover;">
            <div class="card-body">
                <p class="card-text lead">
                    <span class="badge bg-primary me-2"><?php echo htmlspecialchars($event['category']); ?></span>
                </p>
                <div class="alert alert-info d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-calendar-event me-2"></i> **التاريخ والوقت:** <?php echo date('Y-m-d H:i', strtotime($event['event_date'])); ?>
                    </div>
                    <div>
                        <i class="bi bi-geo-alt-fill me-2"></i> **المكان:** <?php echo htmlspecialchars($event['location']); ?>
                    </div>
                </div>

                <h3>الوصف الكامل:</h3>
                <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>

                <hr>

                <div>
                    <a href="#" class="btn btn-success me-2" onclick="alert('تمت إضافة الفعالية إلى التقويم الافتراضي.')">
                        <i class="bi bi-calendar-plus"></i> أضف للتقويم
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://yourwebsite.com/event.php?id=' . $event['id']); ?>" target="_blank" class="btn btn-primary">
                        <i class="bi bi-share"></i> شارك
                    </a>
                    <button type="button" class="btn btn-danger float-end" data-bs-toggle="modal" data-bs-target="#bookingModal">
                        <i class="bi bi-ticket-fill"></i> احجز الآن
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-header">
                **فعاليات ذات صلة**
            </div>
            <ul class="list-group list-group-flush">
                <?php if (count($related_events) > 0): ?>
                    <?php foreach ($related_events as $related): ?>
                        <li class="list-group-item d-flex align-items-center">
                            <img src="<?php echo htmlspecialchars($related['image']); ?>" alt="صورة" class="me-3 rounded" style="width: 50px; height: 50px; object-fit: cover;">
                            <div>
                                <h6 class="mb-0"><a href="event.php?id=<?php echo $related['id']; ?>"><?php echo htmlspecialchars($related['title']); ?></a></h6>
                                <small class="text-muted"><?php echo date('Y-m-d', strtotime($related['event_date'])); ?></small>
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="list-group-item text-center text-muted">لا توجد فعاليات ذات صلة حالياً.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookingModalLabel">حجز تذكرة لـ: <?php echo htmlspecialchars($event['title']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="ticketQuantity" class="form-label">عدد التذاكر</label>
                        <input type="number" class="form-control" id="ticketQuantity" value="1" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="buyerEmail" class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control" id="buyerEmail" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-danger" onclick="alert('عملية الحجز وهمية لغرض المشروع. تم الإرسال بنجاح.')">تأكيد الحجز</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>