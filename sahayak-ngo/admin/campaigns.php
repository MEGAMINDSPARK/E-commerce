<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['admin']); require_once __DIR__ . '/../config/db.php';
if (isset($_GET['delete'])) $pdo->prepare('DELETE FROM campaigns WHERE id=?')->execute([(int)$_GET['delete']]);
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (!empty($_POST['id'])) {
  $pdo->prepare('UPDATE campaigns SET title=?,description=?,goal_amount=?,status=?,image_url=? WHERE id=?')->execute([$_POST['title'],$_POST['description'],$_POST['goal_amount'],$_POST['status'],$_POST['image_url'],(int)$_POST['id']]);
 } else {
  $pdo->prepare('INSERT INTO campaigns(title,description,goal_amount,status,image_url) VALUES(?,?,?,?,?)')->execute([$_POST['title'],$_POST['description'],$_POST['goal_amount'],$_POST['status'],$_POST['image_url']]);
 }
}
$edit=['id'=>'','title'=>'','description'=>'','goal_amount'=>'','status'=>'active','image_url'=>''];
if (isset($_GET['edit'])) { $st=$pdo->prepare('SELECT * FROM campaigns WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch() ?: $edit; }
$rows=$pdo->query('SELECT * FROM campaigns ORDER BY id DESC')->fetchAll();
?>
<h2>Campaign Management</h2>
<form method="post" class="row g-2 mb-3">
<input type="hidden" name="id" value="<?=e((string)$edit['id'])?>">
<div class="col-md-3"><input name="title" value="<?=e($edit['title'])?>" class="form-control" placeholder="Title" required></div>
<div class="col-md-3"><input name="goal_amount" value="<?=e((string)$edit['goal_amount'])?>" class="form-control" placeholder="Goal" required></div>
<div class="col-md-2"><select name="status" class="form-select"><option value="active" <?= $edit['status']==='active'?'selected':'' ?>>active</option><option value="inactive" <?= $edit['status']==='inactive'?'selected':'' ?>>inactive</option></select></div>
<div class="col-md-4"><input name="image_url" value="<?=e($edit['image_url'])?>" class="form-control" placeholder="Image URL"></div>
<div class="col-12"><textarea name="description" class="form-control" placeholder="Description" required><?=e($edit['description'])?></textarea></div>
<div class="col-12"><button class="btn btn-success">Save Campaign</button></div>
</form>
<table class="table table-striped"><tr><th>Title</th><th>Goal</th><th>Status</th><th>Actions</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['title'])?></td><td><?=e((string)$r['goal_amount'])?></td><td><?=e($r['status'])?></td><td><a class="btn btn-sm btn-primary" href="?edit=<?= (int)$r['id'] ?>">Edit</a> <a class="btn btn-sm btn-danger" href="?delete=<?= (int)$r['id'] ?>">Delete</a></td></tr><?php endforeach;?></table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
