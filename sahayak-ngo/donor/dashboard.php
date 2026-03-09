<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['donor']); require_once __DIR__ . '/../config/db.php';
$userId=(int)$_SESSION['user_id'];
$donorId=$pdo->prepare('SELECT id FROM donors WHERE user_id=?'); $donorId->execute([$userId]); $donorId=(int)$donorId->fetchColumn();
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $pdo->prepare('INSERT INTO donations(donor_id,campaign_id,amount) VALUES(?,?,?)')->execute([$donorId,(int)$_POST['campaign_id'],(float)$_POST['amount']]);
  $msg='Donation submitted successfully.';
}
$campaigns=$pdo->query('SELECT * FROM campaigns WHERE status="active" ORDER BY id DESC')->fetchAll();
?>
<h2>Donor Dashboard</h2>
<?php if($msg):?><div class="alert alert-success"><?=e($msg)?></div><?php endif; ?>
<div class="row g-3">
<?php foreach($campaigns as $c): ?>
<div class="col-md-4"><div class="card h-100"><div class="card-body"><h5><?=e($c['title'])?></h5><p><?=e($c['description'])?></p>
<form method="post">
<input type="hidden" name="campaign_id" value="<?= (int)$c['id'] ?>">
<input type="number" step="0.01" min="1" name="amount" class="form-control donation-amount mb-2" placeholder="Donation amount" required>
<button class="btn btn-success w-100">Donate Now</button>
</form></div></div></div>
<?php endforeach; ?>
</div>
<a href="/sahayak-ngo/donor/donations.php" class="btn btn-outline-primary mt-3">My Donation History</a>
<a href="/sahayak-ngo/donor/profile.php" class="btn btn-outline-secondary mt-3">Update Profile</a>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
