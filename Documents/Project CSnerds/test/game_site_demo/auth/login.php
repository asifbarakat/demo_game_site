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

$email = sanitize_email($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');

if (!$email || !$password) {
    set_flash('warning', 'Email and password are required.');
    redirect('index.php');
}

$pdo = db_get_connection();
$stmt = $pdo->prepare('SELECT id, name, email, password_hash, is_verified FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    set_flash('danger', 'Invalid email or password.');
    redirect('index.php');
}

if (!(int)$user['is_verified']) {
    set_flash('warning', 'Please verify your email before logging in.');
    redirect('index.php');
}

// Login
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['user_name'] = (string)$user['name'];
set_flash('success', 'Welcome back, ' . $_SESSION['user_name'] . '!');
redirect('home.php');
