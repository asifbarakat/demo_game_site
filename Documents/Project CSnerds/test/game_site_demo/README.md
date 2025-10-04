# Auth Starter (Bootstrap 5 + PHP + PHPMailer)

A minimal login/registration app with email verification using PHPMailer. Built for XAMPP (Windows) with Bootstrap 5.

## What’s included
- Login, Register, Logout
- Email verification with token expiry (24h)
- Protected dashboard page
- CSRF protection, server+client validation
- PDO (MySQL) with prepared statements

## Prerequisites
- XAMPP (Apache + MySQL)
- PHP 8+ recommended
- PHPMailer available on your PC (Composer or manual)

## 1) Create the database and tables
- Open phpMyAdmin: http://localhost/phpmyadmin
- Create database and tables by importing `database.sql` from this project

## 2) Configure the app
Edit `includes/config.php`:
- DB_HOST/DB_PORT/DB_NAME/DB_USER/DB_PASS (XAMPP default user is `root`, password empty)
- BASE_URL (e.g., `http://localhost/web_final` if this folder is under `htdocs/web_final`)
- MAIL_FROM_EMAIL and MAIL_FROM_NAME

## 3) Hook up PHPMailer
Open `includes/mailer.php`:
- If using Composer, install PHPMailer in your project root: `composer require phpmailer/phpmailer`
- If PHPMailer is installed elsewhere on your PC, uncomment and update the require paths:
  - `PHPMailer.php`, `SMTP.php`, `Exception.php`
- Optionally enable SMTP section and fill host, username, password, port, and encryption

By default, the code falls back to PHP `mail()` if PHPMailer isn’t found. SMTP is recommended for reliability.

## 4) Place the project under XAMPP
- Move this folder to XAMPP `htdocs` as `web_final` (or configure a virtual host)
- Ensure BASE_URL matches your local URL

## 5) Run
- Visit: `http://localhost/web_final/index.php`
- Register a new account, check your email, click verify, then login

## File structure
- `index.php` – Login/Register UI
- `dashboard.php` – Protected page
- `auth/` – Handlers (register/login/logout/verify/resend)
- `includes/` – Config, DB, helpers, mailer
- `assets/js/main.js` – Client-side validation
- `database.sql` – Schema

## Troubleshooting
- Email not sending: configure SMTP in `includes/mailer.php`, or verify that `mail()` works on your environment
- 404 for assets js: ensure URL is correct (`assets/js/main.js`)
- White page/errors: enable error reporting in PHP or check `php_error.log`

## Security notes
- Update to HTTPS in production and set secure cookies/headers
- Consider rate limiting and stronger password policies
- Never expose real SMTP credentials in public repos