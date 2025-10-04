<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('danger', 'Invalid request. Please try again.');
    redirect('../index.php');
}

$email = sanitize_email($_POST['email'] ?? '');
if (!$email) {
    set_flash('warning', 'Please enter your email.');
    redirect('../index.php');
}

$pdo = db_get_connection();
$stmt = $pdo->prepare('SELECT id, name, is_verified FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    set_flash('info', 'If that account exists, we sent a new verification email.');
    redirect('../index.php');
}

if ((int)$user['is_verified'] === 1) {
    set_flash('info', 'Your email is already verified. You can log in.');
    redirect('../index.php');
}

$token = generate_email_token();
$tokenExpires = date('Y-m-d H:i:s', time() + EMAIL_TOKEN_TTL_SECONDS);

$pdo->beginTransaction();
try {
    // Remove previous tokens
    $stmt = $pdo->prepare('DELETE FROM email_verification_tokens WHERE user_id = ?');
    $stmt->execute([$user['id']]);
    // Insert new token
    $stmt = $pdo->prepare('INSERT INTO email_verification_tokens(user_id, token, expires_at, created_at) VALUES(?, ?, ?, NOW())');
    $stmt->execute([$user['id'], $token, $tokenExpires]);
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    error_log($e->getMessage());
    set_flash('danger', 'Could not create a new verification link. Please try again.');
    redirect('../index.php');
}

$link = verification_link($token);
$subject = 'Your verification link';
$html = '<p>Hello ' . htmlspecialchars($user['name']) . ',</p>' .
        '<p>Click the link below to verify your email:</p>' .
        '<p><a href="' . htmlspecialchars($link) . '">Verify Email</a></p>';

mailer_send($email, $user['name'], $subject, $html);
set_flash('success', 'If that account exists, we sent a new verification email.');
redirect('../index.php');
