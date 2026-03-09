<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
$msg=''; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name']); $email=trim($_POST['email']);
    $pass=password_hash($_POST['password'], PASSWORD_DEFAULT);
    try {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,"donor")')->execute([$name,$email,$pass]);
        $uid=(int)$pdo->lastInsertId();
        $pdo->prepare('INSERT INTO donors(user_id,phone,address) VALUES(?,?,?)')->execute([$uid,trim($_POST['phone']),trim($_POST['address'])]);
        $pdo->commit();
        $msg='Donor registration successful.';
    } catch (Throwable $t) { $pdo->rollBack(); $err='Registration failed. Try a unique email.'; }
}
?>
<h2>Donor Registration</h2>
<?php if($msg):?><div class="alert alert-success"><?=e($msg)?></div><?php endif; ?>
<?php if($err):?><div class="alert alert-danger"><?=e($err)?></div><?php endif; ?>
<form method="post" class="row g-2">
    <div class="col-md-6"><input name="name" class="form-control" placeholder="Full Name" required></div>
    <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="col-md-6"><input name="phone" class="form-control" placeholder="Phone"></div>
    <div class="col-md-6"><input name="address" class="form-control" placeholder="Address"></div>
    <div class="col-md-6"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
    <div class="col-12"><button class="btn btn-success">Register</button></div>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
