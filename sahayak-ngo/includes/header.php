<?php
require_once __DIR__ . '/auth.php';
$role = currentRole();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahayak NGO Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/sahayak-ngo/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/sahayak-ngo/index.php">Sahayak (Sky) NGO</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/pages/about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/pages/campaigns.php">Campaigns</a></li>
                <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/pages/events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/pages/contact.php">Contact</a></li>
                <?php if (!$role): ?>
                    <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/pages/donate.php">Donate</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/pages/volunteer.php">Volunteer</a></li>
                <?php elseif ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/admin/dashboard.php">Admin Panel</a></li>
                <?php elseif ($role === 'donor'): ?>
                    <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/donor/dashboard.php">Donor Dashboard</a></li>
                <?php elseif ($role === 'volunteer'): ?>
                    <li class="nav-item"><a class="nav-link" href="/sahayak-ngo/volunteer/dashboard.php">Volunteer Dashboard</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex gap-2">
                <?php if (!$role): ?>
                    <a class="btn btn-light btn-sm" href="/sahayak-ngo/login_admin.php">Admin Login</a>
                    <a class="btn btn-light btn-sm" href="/sahayak-ngo/login_donor.php">Donor Login</a>
                    <a class="btn btn-light btn-sm" href="/sahayak-ngo/login_volunteer.php">Volunteer Login</a>
                <?php else: ?>
                    <span class="text-white small align-self-center">Logged in as <?= e(ucfirst($role)) ?></span>
                    <a class="btn btn-warning btn-sm" href="/sahayak-ngo/logout.php">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="container py-4">
