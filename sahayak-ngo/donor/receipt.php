<?php
require_once __DIR__ . '/../includes/auth.php'; requireLogin(['donor']); require_once __DIR__ . '/../config/db.php';
$id=(int)($_GET['id'] ?? 0);
$stmt=$pdo->prepare('SELECT d.*,u.name,c.title FROM donations d JOIN donors dn ON d.donor_id=dn.id JOIN users u ON dn.user_id=u.id JOIN campaigns c ON d.campaign_id=c.id WHERE d.id=? AND dn.user_id=?');
$stmt->execute([$id,(int)$_SESSION['user_id']]);
$r=$stmt->fetch();
if(!$r){die('Receipt not found');}
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="receipt-'.$id.'.txt"');
echo "Sahayak NGO Donation Receipt\nDonor: {$r['name']}\nCampaign: {$r['title']}\nAmount: {$r['amount']}\nDate: {$r['donated_at']}\n";
