<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
$campaigns = $pdo->query('SELECT * FROM campaigns ORDER BY id DESC')->fetchAll();
?>
<h2>Our Campaigns</h2>
<div class="row g-4">
<?php foreach ($campaigns as $c): ?>
    <div class="col-md-4">
        <div class="card h-100">
            <img src="<?= e($c['image_url'] ?: 'https://picsum.photos/seed/c' . $c['id'] . '/600/400') ?>" class="card-img-top" alt="campaign">
            <div class="card-body">
                <h5><?= e($c['title']) ?></h5>
                <p><?= e($c['description']) ?></p>
                <p><strong>Goal:</strong> ₹<?= number_format((float)$c['goal_amount'],2) ?></p>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
