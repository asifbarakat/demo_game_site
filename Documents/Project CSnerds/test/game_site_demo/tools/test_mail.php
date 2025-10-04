<?php
// Simple test page to verify SMTP settings
session_start();
require_once __DIR__ . '/../includes/functions.php';

$me = $_GET['to'] ?? '';

if ($me) {
    $ok = mailer_send($me, 'Tester', 'SMTP Test', '<p>This is a test email from Auth Starter.</p>');
    if ($ok) {
        set_flash('success', 'Test email sent to ' . htmlspecialchars($me));
    } else {
        set_flash('danger', 'Failed to send test email. Check SMTP settings and logs.');
    }
    redirect('../index.php');
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SMTP Test</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> body { padding: 2rem; } </style>
  </head>
<body>
  <div class="container">
    <h1 class="h4 mb-3">Send SMTP Test Email</h1>
    <form class="row gy-2" method="GET">
      <div class="col-md-6">
        <label class="form-label">Recipient email</label>
        <input class="form-control" type="email" name="to" placeholder="you@example.com" required />
      </div>
      <div class="col-12">
        <button class="btn btn-primary" type="submit">Send</button>
        <a class="btn btn-link" href="../index.php">Back</a>
      </div>
    </form>
  </div>
</body>
</html>
