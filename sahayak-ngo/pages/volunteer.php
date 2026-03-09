<?php require_once __DIR__ . '/../includes/header.php'; ?>
<h2>Volunteer With Us</h2>
<p>Join our volunteer network and help in events, education drives, and field operations.</p>
<img src="https://picsum.photos/seed/volunteersky/1200/350" class="img-fluid rounded mb-3" alt="Volunteer image">
<?php if (!isLoggedIn()): ?>
<a class="btn btn-success" href="/sahayak-ngo/register_volunteer.php">Register as Volunteer</a>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
