<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['volunteer']); require_once __DIR__ . '/../config/db.php';
$uid=(int)$_SESSION['user_id'];
$volStmt=$pdo->prepare('SELECT id,status FROM volunteers WHERE user_id=?'); $volStmt->execute([$uid]); $vol=$volStmt->fetch();
$tasks=[];
if($vol){ $t=$pdo->prepare('SELECT * FROM tasks WHERE volunteer_id=? ORDER BY id DESC'); $t->execute([(int)$vol['id']]); $tasks=$t->fetchAll(); }
$events=$pdo->query('SELECT * FROM events ORDER BY event_date ASC')->fetchAll();
?>
<h2>Volunteer Dashboard</h2>
<div class="alert alert-info">Application status: <strong><?= e($vol['status'] ?? 'pending') ?></strong></div>
<a href="/sahayak-ngo/volunteer/profile.php" class="btn btn-outline-secondary mb-3">Update Profile</a>
<h4>Assigned Tasks</h4>
<table class="table"><tr><th>Task</th><th>Due Date</th><th>Status</th></tr><?php foreach($tasks as $task):?><tr><td><?=e($task['title'])?></td><td><?=e($task['due_date'])?></td><td><?=e($task['status'])?></td></tr><?php endforeach;?></table>
<h4>Upcoming Events</h4>
<ul><?php foreach($events as $e):?><li><?=e($e['title'])?> - <?=e($e['event_date'])?> at <?=e($e['location'])?></li><?php endforeach;?></ul>
<a class="btn btn-outline-primary" href="/sahayak-ngo/pages/events.php">React to Events</a>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
