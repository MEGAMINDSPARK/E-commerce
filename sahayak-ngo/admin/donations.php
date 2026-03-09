<?php
require_once __DIR__ . '/../includes/header.php'; require_once __DIR__ . '/../includes/auth.php'; requireLogin(['admin']); require_once __DIR__ . '/../config/db.php';
$rows=$pdo->query('SELECT d.id,u.name donor,c.title campaign,d.amount,d.donated_at FROM donations d JOIN donors dn ON d.donor_id=dn.id JOIN users u ON dn.user_id=u.id JOIN campaigns c ON d.campaign_id=c.id ORDER BY d.id DESC')->fetchAll();
$report=$pdo->query('SELECT c.title,SUM(d.amount) total FROM donations d JOIN campaigns c ON d.campaign_id=c.id GROUP BY c.id')->fetchAll();
?>
<h2>Donation Management & Reports</h2>
<table class="table table-bordered"><tr><th>Donor</th><th>Campaign</th><th>Amount</th><th>Date</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['donor'])?></td><td><?=e($r['campaign'])?></td><td>₹<?=e((string)$r['amount'])?></td><td><?=e($r['donated_at'])?></td></tr><?php endforeach;?></table>
<h4>Campaign-wise Report</h4>
<ul><?php foreach($report as $rp):?><li><?=e($rp['title'])?>: ₹<?=e((string)$rp['total'])?></li><?php endforeach;?></ul>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
