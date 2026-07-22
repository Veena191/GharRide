# GharRide Backend (PHP)

This folder contains a PHP backend for authentication, bookings, emails, and AJAX search.

## Setup
1) Install PHP dependencies (PHPMailer):

```bash
cd C:\\xampp\\htdocs\\crud\\GharRide\\backend
composer install
```

2) Create a database and import schema:
- Create DB named `gharride_db` (or update `config/.env`).
- Import `db/schema.sql` in phpMyAdmin.

3) Configure env:
- Copy `config/.env.example` to `config/.env` and fill in DB + SMTP values.

4) Seed admin user:

```bash
php scripts/seed_admin.php
```

## Endpoints
- `api/auth_signup.php` — signup (POST)
- `api/auth_login.php` — login (POST)
- `api/auth_logout.php` — logout
- `api/booking_create.php` — create booking (POST)
- `api/search_listings.php` — listing search (GET)

## Security
- Passwords are hashed with `password_hash()`.
- Sessions use secure settings and regeneration.
- Admin access is restricted via role checks.

## Test harness
Run a quick backend self-test:

```bash
php scripts/self_test.php
```

