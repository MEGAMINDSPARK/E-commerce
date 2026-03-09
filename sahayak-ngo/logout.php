<?php
require_once __DIR__ . '/includes/auth.php';
session_unset();
session_destroy();
header('Location: /sahayak-ngo/index.php');
