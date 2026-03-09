<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="hero mb-4">
    <h1>Welcome to Sahayak (Sky) NGO Management and Donation System</h1>
    <p class="lead">Support campaigns, volunteer, and build impact with one centralized platform.</p>
    <?php if (!isLoggedIn()): ?>
    <a href="/sahayak-ngo/register_donor.php" class="btn btn-light">Become a Donor</a>
    <a href="/sahayak-ngo/register_volunteer.php" class="btn btn-outline-light">Become a Volunteer</a>
    <?php endif; ?>
</section>
<div class="row g-4">
    <div class="col-md-4"><div class="card h-100"><img src="https://picsum.photos/seed/ngo1/600/400" class="card-img-top" alt="education"><div class="card-body"><h5>Education Support</h5><p>Provide school materials and scholarships to children.</p></div></div></div>
    <div class="col-md-4"><div class="card h-100"><img src="https://picsum.photos/seed/ngo2/600/400" class="card-img-top" alt="health"><div class="card-body"><h5>Healthcare Camps</h5><p>Help rural families access primary healthcare and medicine.</p></div></div></div>
    <div class="col-md-4"><div class="card h-100"><img src="https://picsum.photos/seed/ngo3/600/400" class="card-img-top" alt="women"><div class="card-body"><h5>Women Empowerment</h5><p>Support skills training and livelihoods for women.</p></div></div></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
