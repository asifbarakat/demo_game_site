<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
auth_require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard • <?=htmlspecialchars(APP_NAME)?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#"><?=htmlspecialchars(APP_NAME)?></a>
            <div class="d-flex">
                <a class="btn btn-outline-danger" href="<?= rtrim(BASE_URL,'/') ?>/auth/logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <main class="container py-5">
        <?php if ($flash = consume_flash()): ?>
            <div class="alert alert-<?=htmlspecialchars($flash['type'])?>" role="alert">
                <?=htmlspecialchars($flash['message'])?>
            </div>
        <?php endif; ?>
        <h1 class="h3">Welcome, <?=htmlspecialchars($_SESSION['user_name'] ?? 'User')?>!</h1>
        <p class="text-muted">This is a protected page. Only logged-in users can see it.</p>
    </main>
</body>
</html>
