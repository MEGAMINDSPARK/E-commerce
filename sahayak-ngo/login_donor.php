<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=? AND role="donor" LIMIT 1');
    $stmt->execute([trim($_POST['email'])]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = 'donor';
        header('Location: /sahayak-ngo/donor/dashboard.php'); exit;
    }
    $error = 'Invalid donor credentials.';
}
?>
<h2>Donor Login</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="col-md-6">
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
    <button class="btn btn-primary">Login</button>
    <a href="/sahayak-ngo/register_donor.php" class="btn btn-link">Register</a>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
