<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id'], $_SESSION['role']);
}

function currentRole(): ?string {
    return $_SESSION['role'] ?? null;
}

function requireLogin(array $roles = []): void {
    if (!isLoggedIn()) {
        header('Location: /sahayak-ngo/login_donor.php');
        exit;
    }

    if (!empty($roles) && !in_array(currentRole(), $roles, true)) {
        http_response_code(403);
        echo 'Access denied.';
        exit;
    }
}

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
