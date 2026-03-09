<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO contact_messages(name,email,message) VALUES(?,?,?)');
    $stmt->execute([trim($_POST['name']), trim($_POST['email']), trim($_POST['message'])]);
    $msg = 'Thanks! Your message has been submitted.';
}
?>
<h2>Contact Us</h2>
<img src="https://picsum.photos/seed/contactsky/1200/350" class="img-fluid rounded mb-3" alt="Contact image">
<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<form method="post" class="row g-3">
    <div class="col-md-6"><input name="name" class="form-control" placeholder="Name" required></div>
    <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="col-12"><textarea name="message" class="form-control" rows="4" placeholder="Message" required></textarea></div>
    <div class="col-12"><button class="btn btn-primary">Send</button></div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
