<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && in_array(currentRole(), ['donor','volunteer'], true)) {
    $eventId = (int)($_POST['event_id'] ?? 0);
    $reaction = $_POST['reaction'] ?? 'like';
    if (in_array($reaction, ['like', 'love', 'support'], true)) {
        $stmt = $pdo->prepare('REPLACE INTO event_reactions(event_id,user_id,reaction) VALUES(?,?,?)');
        $stmt->execute([$eventId, $_SESSION['user_id'], $reaction]);
    }
}
$events = $pdo->query('SELECT * FROM events ORDER BY event_date ASC')->fetchAll();
?>
<h2>Upcoming Events</h2>
<div class="row g-4">
<?php foreach ($events as $event):
    $countStmt = $pdo->prepare('SELECT reaction, COUNT(*) c FROM event_reactions WHERE event_id=? GROUP BY reaction');
    $countStmt->execute([$event['id']]);
    $counts = $countStmt->fetchAll();
?>
<div class="col-md-6">
    <div class="card h-100">
        <img src="<?= e($event['image_url'] ?: 'https://picsum.photos/seed/event'.$event['id'].'/600/400') ?>" class="card-img-top" alt="event image">
        <div class="card-body">
            <h5><?= e($event['title']) ?></h5>
            <p><?= e($event['description']) ?></p>
            <p><strong>Date:</strong> <?= e($event['event_date']) ?> | <strong>Location:</strong> <?= e($event['location']) ?></p>
            <p class="small">Reactions:
                <?php foreach ($counts as $c) echo e($c['reaction']) . ' (' . (int)$c['c'] . ') '; ?>
            </p>
            <?php if (isLoggedIn() && in_array(currentRole(), ['donor','volunteer'], true)): ?>
            <form method="post" class="d-flex gap-2">
                <input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>">
                <button name="reaction" value="like" class="btn btn-outline-primary btn-sm">👍 Like</button>
                <button name="reaction" value="love" class="btn btn-outline-danger btn-sm">❤️ Love</button>
                <button name="reaction" value="support" class="btn btn-outline-success btn-sm">🙌 Support</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
