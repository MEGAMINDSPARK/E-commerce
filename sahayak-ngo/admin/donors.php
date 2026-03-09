<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['admin']); require_once __DIR__ . '/../config/db.php';
if (isset($_GET['delete'])) { $pdo->prepare('DELETE FROM users WHERE id=? AND role="donor"')->execute([(int)$_GET['delete']]); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $pdo->prepare('UPDATE donors d JOIN users u ON d.user_id=u.id SET u.name=?, d.phone=?, d.address=? WHERE d.user_id=?')->execute([trim($_POST['name']),trim($_POST['phone']),trim($_POST['address']),(int)$_POST['user_id']]);
}
$rows=$pdo->query('SELECT u.id user_id,u.name,u.email,d.phone,d.address FROM users u JOIN donors d ON u.id=d.user_id ORDER BY u.id DESC')->fetchAll();
?>
<h2>Donor Management</h2>
<table class="table table-bordered table-striped"><tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Actions</th></tr>
<?php foreach($rows as $r): ?><tr>
<td><?=e($r['name'])?></td><td><?=e($r['email'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['address'])?></td>
<td>
<form method="post" class="d-flex gap-1 flex-wrap">
<input type="hidden" name="user_id" value="<?= (int)$r['user_id'] ?>">
<input name="name" value="<?=e($r['name'])?>" class="form-control form-control-sm">
<input name="phone" value="<?=e($r['phone'])?>" class="form-control form-control-sm">
<input name="address" value="<?=e($r['address'])?>" class="form-control form-control-sm">
<button class="btn btn-sm btn-success">Update</button>
<a class="btn btn-sm btn-danger" href="?delete=<?= (int)$r['user_id'] ?>">Delete</a>
</form>
</td></tr><?php endforeach; ?></table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
