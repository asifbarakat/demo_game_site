<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('danger', 'Invalid request. Please try again.');
    redirect('index.php');
}

$name = sanitize_text($_POST['name'] ?? '');
$email = sanitize_email($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');
$confirm = (string)($_POST['confirm_password'] ?? '');

if (!$name || !$email || strlen($password) < 8 || $password !== $confirm) {
    set_flash('warning', 'Please fill the form correctly.');
    redirect('index.php');
}

$pdo = db_get_connection();

// Check if user exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    set_flash('warning', 'An account with this email already exists.');
    redirect('index.php');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$token = generate_email_token();
$tokenExpires = date('Y-m-d H:i:s', time() + EMAIL_TOKEN_TTL_SECONDS);

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('INSERT INTO users(name, email, password_hash, is_verified, created_at, updated_at) VALUES(?, ?, ?, 0, NOW(), NOW())');
    $stmt->execute([$name, $email, $hash]);
    $userId = (int)$pdo->lastInsertId();

    $stmt = $pdo->prepare('INSERT INTO email_verification_tokens(user_id, token, expires_at, created_at) VALUES(?, ?, ?, NOW())');
    $stmt->execute([$userId, $token, $tokenExpires]);
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    error_log($e->getMessage());
    set_flash('danger', 'Something went wrong. Please try again.');
    redirect('index.php');
}

$link = verification_link($token);
$subject = 'Verify your email';
$html = '<p>Hello ' . htmlspecialchars($name) . ',</p>' .
        '<p>Thanks for registering at ' . htmlspecialchars(APP_NAME) . '. Please verify your email by clicking the link below:</p>' .
        '<p><a href="' . htmlspecialchars($link) . '">Verify Email</a></p>' .
        '<p>If you did not sign up, you can ignore this email.</p>';

if (mailer_send($email, $name, $subject, $html)) {
    set_flash('success', 'Registration successful! Please check your email to verify your account.');
} else {
    set_flash('warning', 'Registration successful, but failed to send verification email. Contact support or try resending.');
}

redirect('index.php');
