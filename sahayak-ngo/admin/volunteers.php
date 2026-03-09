<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['admin']); require_once __DIR__ . '/../config/db.php';
if (isset($_GET['approve'])) $pdo->prepare('UPDATE volunteers SET status="approved" WHERE id=?')->execute([(int)$_GET['approve']]);
if (isset($_GET['reject'])) $pdo->prepare('UPDATE volunteers SET status="rejected" WHERE id=?')->execute([(int)$_GET['reject']]);
$rows=$pdo->query('SELECT v.id,u.name,u.email,v.skills,v.status FROM volunteers v JOIN users u ON v.user_id=u.id ORDER BY v.id DESC')->fetchAll();
?>
<h2>Volunteer Management</h2>
<table class="table table-bordered"><tr><th>Name</th><th>Email</th><th>Skills</th><th>Status</th><th>Actions</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['email'])?></td><td><?=e($r['skills'])?></td><td><?=e($r['status'])?></td>
<td><a class="btn btn-sm btn-success" href="?approve=<?= (int)$r['id'] ?>">Approve</a> <a class="btn btn-sm btn-warning" href="?reject=<?= (int)$r['id'] ?>">Reject</a></td></tr><?php endforeach; ?></table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
