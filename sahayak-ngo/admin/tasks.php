<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['admin']); require_once __DIR__ . '/../config/db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $pdo->prepare('INSERT INTO tasks(volunteer_id,title,description,due_date,status) VALUES(?,?,?,?,"assigned")')->execute([(int)$_POST['volunteer_id'],$_POST['title'],$_POST['description'],$_POST['due_date']]);
}
$vols=$pdo->query('SELECT id FROM volunteers WHERE status="approved"')->fetchAll();
$rows=$pdo->query('SELECT t.*,u.name FROM tasks t JOIN volunteers v ON t.volunteer_id=v.id JOIN users u ON v.user_id=u.id ORDER BY t.id DESC')->fetchAll();
?>
<h2>Task Assignment</h2>
<form method="post" class="row g-2 mb-3">
<div class="col-md-3"><select name="volunteer_id" class="form-select"><?php foreach($vols as $v):?><option value="<?= (int)$v['id'] ?>">Volunteer #<?= (int)$v['id'] ?></option><?php endforeach;?></select></div>
<div class="col-md-3"><input name="title" class="form-control" placeholder="Task title" required></div>
<div class="col-md-3"><input type="date" name="due_date" class="form-control" required></div>
<div class="col-md-3"><button class="btn btn-primary">Assign</button></div>
<div class="col-12"><textarea name="description" class="form-control" placeholder="Task details"></textarea></div>
</form>
<table class="table"><tr><th>Volunteer</th><th>Task</th><th>Due</th><th>Status</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['name'])?></td><td><?=e($r['title'])?></td><td><?=e($r['due_date'])?></td><td><?=e($r['status'])?></td></tr><?php endforeach;?></table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
