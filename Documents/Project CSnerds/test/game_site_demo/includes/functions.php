<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/mailer.php';

function redirect(string $path): void {
    // Allows absolute URLs or relative paths
    if (!preg_match('#^https?://#', $path)) {
        $path = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
    header('Location: ' . $path);
    exit;
}

function ensure_csrf_token(): void {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function verify_csrf_token(?string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function consume_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function sanitize_email(string $email): string {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL) ?: '';
}

function sanitize_text(string $text): string {
    return trim($text);
}

function auth_require_login(): void {
    if (empty($_SESSION['user_id'])) {
        set_flash('warning', 'Please login to continue.');
        redirect('index.php');
    }
}

function generate_email_token(): string {
    return bin2hex(random_bytes(32));
}

function verification_link(string $token): string {
    return rtrim(BASE_URL, '/') . '/auth/verify.php?token=' . urlencode($token);
}
