<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['donor']); require_once __DIR__ . '/../config/db.php';
$userId=(int)$_SESSION['user_id'];
$stmt=$pdo->prepare('SELECT d.*,c.title FROM donations d JOIN donors dn ON d.donor_id=dn.id JOIN campaigns c ON d.campaign_id=c.id WHERE dn.user_id=? ORDER BY d.id DESC'); $stmt->execute([$userId]); $rows=$stmt->fetchAll();
?>
<h2>Donation History</h2>
<table class="table table-striped"><tr><th>Campaign</th><th>Amount</th><th>Date</th><th>Receipt</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['title'])?></td><td>₹<?=e((string)$r['amount'])?></td><td><?=e($r['donated_at'])?></td><td><a class="btn btn-sm btn-primary" href="/sahayak-ngo/donor/receipt.php?id=<?= (int)$r['id'] ?>">Download</a></td></tr><?php endforeach;?></table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
