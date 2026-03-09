<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['admin']); require_once __DIR__ . '/../config/db.php';
if (isset($_GET['delete'])) $pdo->prepare('DELETE FROM events WHERE id=?')->execute([(int)$_GET['delete']]);
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (!empty($_POST['id'])) {
  $pdo->prepare('UPDATE events SET title=?,description=?,event_date=?,location=?,image_url=? WHERE id=?')->execute([$_POST['title'],$_POST['description'],$_POST['event_date'],$_POST['location'],$_POST['image_url'],(int)$_POST['id']]);
 } else {
  $pdo->prepare('INSERT INTO events(title,description,event_date,location,image_url,created_by) VALUES(?,?,?,?,?,?)')->execute([$_POST['title'],$_POST['description'],$_POST['event_date'],$_POST['location'],$_POST['image_url'],$_SESSION['user_id']]);
 }
}
$edit=['id'=>'','title'=>'','description'=>'','event_date'=>'','location'=>'','image_url'=>''];
if (isset($_GET['edit'])) { $st=$pdo->prepare('SELECT * FROM events WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch() ?: $edit; }
$rows=$pdo->query('SELECT * FROM events ORDER BY event_date ASC')->fetchAll();
?>
<h2>Event Management</h2>
<form method="post" class="row g-2 mb-3">
<input type="hidden" name="id" value="<?=e((string)$edit['id'])?>">
<div class="col-md-4"><input name="title" value="<?=e($edit['title'])?>" class="form-control" placeholder="Title" required></div>
<div class="col-md-4"><input type="date" name="event_date" value="<?=e($edit['event_date'])?>" class="form-control" required></div>
<div class="col-md-4"><input name="location" value="<?=e($edit['location'])?>" class="form-control" placeholder="Location" required></div>
<div class="col-12"><textarea name="description" class="form-control" placeholder="Description" required><?=e($edit['description'])?></textarea></div>
<div class="col-12"><input name="image_url" value="<?=e($edit['image_url'])?>" class="form-control" placeholder="Image URL"></div>
<div class="col-12"><button class="btn btn-success">Save Event</button></div>
</form>
<table class="table"><tr><th>Title</th><th>Date</th><th>Location</th><th>Actions</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['title'])?></td><td><?=e($r['event_date'])?></td><td><?=e($r['location'])?></td><td><a class="btn btn-sm btn-primary" href="?edit=<?= (int)$r['id'] ?>">Edit</a> <a class="btn btn-sm btn-danger" href="?delete=<?= (int)$r['id'] ?>">Delete</a></td></tr><?php endforeach;?></table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
