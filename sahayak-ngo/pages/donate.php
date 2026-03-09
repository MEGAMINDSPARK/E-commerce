<?php
require_once __DIR__ . '/../includes/auth.php';
if (currentRole() !== 'donor') { header('Location: /sahayak-ngo/login_donor.php'); exit; }
header('Location: /sahayak-ngo/donor/dashboard.php');
