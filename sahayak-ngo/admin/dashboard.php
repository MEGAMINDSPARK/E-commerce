<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin(['admin']);
require_once __DIR__ . '/../config/db.php';
$stats = [
 'total_donations' => $pdo->query('SELECT COALESCE(SUM(amount),0) FROM donations')->fetchColumn(),
 'total_donors' => $pdo->query('SELECT COUNT(*) FROM donors')->fetchColumn(),
 'total_volunteers' => $pdo->query('SELECT COUNT(*) FROM volunteers')->fetchColumn(),
 'active_campaigns' => $pdo->query('SELECT COUNT(*) FROM campaigns WHERE status="active"')->fetchColumn(),
];
?>
<h2>Admin Dashboard</h2>
<div class="row g-3">
  <div class="col-md-3"><div class="card p-3"><h6>Total Donations</h6><h4>₹<?= number_format((float)$stats['total_donations'],2) ?></h4></div></div>
  <div class="col-md-3"><div class="card p-3"><h6>Total Donors</h6><h4><?= (int)$stats['total_donors'] ?></h4></div></div>
  <div class="col-md-3"><div class="card p-3"><h6>Total Volunteers</h6><h4><?= (int)$stats['total_volunteers'] ?></h4></div></div>
  <div class="col-md-3"><div class="card p-3"><h6>Active Campaigns</h6><h4><?= (int)$stats['active_campaigns'] ?></h4></div></div>
</div>
<div class="mt-4 d-flex flex-wrap gap-2">
 <a class="btn btn-outline-primary" href="/sahayak-ngo/admin/donors.php">Manage Donors</a>
 <a class="btn btn-outline-primary" href="/sahayak-ngo/admin/volunteers.php">Manage Volunteers</a>
 <a class="btn btn-outline-primary" href="/sahayak-ngo/admin/campaigns.php">Manage Campaigns</a>
 <a class="btn btn-outline-primary" href="/sahayak-ngo/admin/donations.php">Donation Reports</a>
 <a class="btn btn-outline-primary" href="/sahayak-ngo/admin/events.php">Manage Events</a>
 <a class="btn btn-outline-primary" href="/sahayak-ngo/admin/tasks.php">Assign Tasks</a>
 <a class="btn btn-outline-primary" href="/sahayak-ngo/admin/messages.php">Messages</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
