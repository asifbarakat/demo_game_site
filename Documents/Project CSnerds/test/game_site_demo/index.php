<?php
session_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// If already logged in, go to dashboard
if (isset($_SESSION['user_id'])) {
    redirect('home.php');
}

ensure_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Auth Starter • Login & Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body { min-height: 100vh; display: grid; place-items: center; background: #f6f8fb; }
        .auth-card { max-width: 900px; width: 100%; }
        .brand { font-weight: 700; letter-spacing: .3px; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 auth-card">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h4 brand m-0">Auth Starter</h1>
                            <span class="text-muted small">Bootstrap 5 + PHP</span>
                        </div>

                        <?php if ($flash = consume_flash()): ?>
                            <div class="alert alert-<?=htmlspecialchars($flash['type'])?>" role="alert">
                                <?=htmlspecialchars($flash['message'])?>
                            </div>
                        <?php endif; ?>

                        <ul class="nav nav-tabs" id="authTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab" aria-controls="login" aria-selected="true">Login</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab" aria-controls="register" aria-selected="false">Register</button>
                            </li>
                        </ul>
                        <div class="tab-content pt-4" id="authTabsContent">
                            <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
                                <form class="needs-validation" novalidate method="POST" action="<?= rtrim(BASE_URL,'/') ?>/auth/login.php">
                                    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION['csrf_token'])?>">
                                    <div class="mb-3">
                                        <label for="loginEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="loginEmail" name="email" placeholder="you@example.com" required>
                                        <div class="invalid-feedback">Please enter a valid email.</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="loginPassword" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="loginPassword" name="password" minlength="8" required>
                                        <div class="invalid-feedback">Password is required (min 8 chars).</div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <button class="btn btn-primary" type="submit">Login</button>
                                        <a class="small" href="#" data-bs-toggle="collapse" data-bs-target="#resend" aria-expanded="false">Resend verification email</a>
                                    </div>
                                </form>
                                <div class="collapse mt-3" id="resend">
                                    <form class="row g-2 needs-validation" novalidate method="POST" action="<?= rtrim(BASE_URL,'/') ?>/auth/resend_verification.php">
                                        <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION['csrf_token'])?>">
                                        <div class="col-md-8">
                                            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                                            <div class="invalid-feedback">Email is required.</div>
                                        </div>
                                        <div class="col-md-4 d-grid">
                                            <button class="btn btn-outline-secondary" type="submit">Resend</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
                                <form class="needs-validation" novalidate method="POST" action="<?= rtrim(BASE_URL,'/') ?>/auth/register.php">
                                    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION['csrf_token'])?>">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="name">Full name</label>
                                            <input class="form-control" type="text" id="name" name="name" minlength="2" required />
                                            <div class="invalid-feedback">Please enter your name.</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="regEmail">Email</label>
                                            <input class="form-control" type="email" id="regEmail" name="email" required />
                                            <div class="invalid-feedback">Please enter a valid email.</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="regPassword">Password</label>
                                            <input class="form-control" type="password" id="regPassword" name="password" minlength="8" required />
                                            <div class="invalid-feedback">Min 8 characters.</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="confirmPassword">Confirm Password</label>
                                            <input class="form-control" type="password" id="confirmPassword" name="confirm_password" minlength="8" required />
                                            <div class="invalid-feedback">Passwords must match.</div>
                                        </div>
                                        <div class="col-12 d-grid d-md-flex gap-2">
                                            <button class="btn btn-success" type="submit">Create account</button>
                                            <button class="btn btn-outline-secondary" type="reset">Reset</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <hr class="my-4" />
                        <p class="text-muted small mb-0">By continuing you agree to our terms and privacy policy.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Match register password fields
        (function(){
            const p1 = document.getElementById('regPassword');
            const p2 = document.getElementById('confirmPassword');
            if (p1 && p2) {
                const validate = () => { p2.setCustomValidity(p1.value !== p2.value ? 'Passwords do not match' : ''); };
                p1.addEventListener('input', validate);
                p2.addEventListener('input', validate);
            }
        })();
    </script>
</body>
</html>
