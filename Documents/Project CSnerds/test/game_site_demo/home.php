<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
auth_require_login();

$downloadDir = __DIR__ . '/downloads';
$baseUrl = rtrim(BASE_URL, '/') . '/downloads/';
$files = [];
if (is_dir($downloadDir)) {
    foreach (scandir($downloadDir) as $f) {
        if ($f === '.' || $f === '..') continue;
        $path = $downloadDir . DIRECTORY_SEPARATOR . $f;
        if (is_file($path)) {
            $size = filesize($path);
            $files[] = [
                'name' => $f,
                'url' => $baseUrl . rawurlencode($f),
                'size' => $size,
            ];
        }
    }
}

function human_size($bytes) {
    $units = ['B','KB','MB','GB','TB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units)-1) { $bytes /= 1024; $i++; }
    return sprintf('%.1f %s', $bytes, $units[$i]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Game Downloads • <?=htmlspecialchars(APP_NAME)?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Game Downloads</a>
            <div class="ms-auto d-flex gap-2 align-items-center text-white">
                <span class="small">Hi, <?=htmlspecialchars($_SESSION['user_name'] ?? 'Player')?>!</span>
                <a class="btn btn-outline-light btn-sm" href="<?= rtrim(BASE_URL,'/') ?>/auth/logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <main class="container py-4">
        <?php if ($flash = consume_flash()): ?>
            <div class="alert alert-<?=htmlspecialchars($flash['type'])?>" role="alert">
                <?=htmlspecialchars($flash['message'])?>
            </div>
        <?php endif; ?>

        <h1 class="h4 mb-3">Available Games</h1>
        <p class="text-muted">Click a file to download. Place your game files in the <code>downloads</code> folder.</p>

        <?php if (empty($files)): ?>
            <div class="alert alert-info">No files yet. Add files to the <code>downloads</code> folder.</div>
        <?php else: ?>
            <div class="list-group shadow-sm">
                <?php foreach ($files as $file): ?>
                    <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?=htmlspecialchars($file['url'])?>" download>
                        <span><?=htmlspecialchars($file['name'])?></span>
                        <span class="badge bg-secondary rounded-pill"><?=human_size($file['size'])?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
