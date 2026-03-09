<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['donor']); require_once __DIR__ . '/../config/db.php';
$userId=(int)$_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD']==='POST') {
  $pdo->prepare('UPDATE users SET name=?, email=? WHERE id=?')->execute([$_POST['name'],$_POST['email'],$userId]);
  $pdo->prepare('UPDATE donors SET phone=?, address=? WHERE user_id=?')->execute([$_POST['phone'],$_POST['address'],$userId]);
}
$stmt=$pdo->prepare('SELECT u.name,u.email,d.phone,d.address FROM users u JOIN donors d ON u.id=d.user_id WHERE u.id=?'); $stmt->execute([$userId]); $r=$stmt->fetch();
?>
<h2>Update Donor Profile</h2>
<form method="post" class="row g-2 col-md-8">
<input name="name" value="<?=e($r['name'])?>" class="form-control" required>
<input type="email" name="email" value="<?=e($r['email'])?>" class="form-control" required>
<input name="phone" value="<?=e($r['phone'])?>" class="form-control">
<input name="address" value="<?=e($r['address'])?>" class="form-control">
<button class="btn btn-success">Save</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
