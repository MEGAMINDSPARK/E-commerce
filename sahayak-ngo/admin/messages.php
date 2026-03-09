<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['admin']); require_once __DIR__ . '/../config/db.php';
$rows=$pdo->query('SELECT * FROM contact_messages ORDER BY id DESC')->fetchAll();
?>
<h2>Contact Messages</h2>
<table class="table table-bordered"><tr><th>Name</th><th>Email</th><th>Message</th><th>Time</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['name'])?></td><td><?=e($r['email'])?></td><td><?=e($r['message'])?></td><td><?=e($r['created_at'])?></td></tr><?php endforeach;?></table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
