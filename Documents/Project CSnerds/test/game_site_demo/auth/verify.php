<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

$token = $_GET['token'] ?? '';
if (!$token) {
    set_flash('danger', 'Invalid verification link.');
    redirect('../index.php');
}

$pdo = db_get_connection();
$stmt = $pdo->prepare('SELECT evt.user_id, evt.expires_at, u.is_verified FROM email_verification_tokens evt JOIN users u ON u.id = evt.user_id WHERE evt.token = ? LIMIT 1');
$stmt->execute([$token]);
$row = $stmt->fetch();

if (!$row) {
    set_flash('danger', 'Invalid or used verification link.');
    redirect('../index.php');
}

if ((int)$row['is_verified'] === 1) {
    set_flash('info', 'Your email is already verified. You can log in.');
    redirect('../index.php');
}

if (strtotime($row['expires_at']) < time()) {
    set_flash('warning', 'Verification link expired. Please resend a new verification email.');
    redirect('../index.php');
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('UPDATE users SET is_verified = 1, updated_at = NOW() WHERE id = ?');
    $stmt->execute([$row['user_id']]);
    $stmt = $pdo->prepare('DELETE FROM email_verification_tokens WHERE user_id = ?');
    $stmt->execute([$row['user_id']]);
    $pdo->commit();
    set_flash('success', 'Email verified! You can now log in.');
} catch (Throwable $e) {
    $pdo->rollBack();
    error_log($e->getMessage());
    set_flash('danger', 'Verification failed. Please try again.');
}

redirect('../index.php');
