# PharmaStock - Secure Pharmacy Stock System
IT311 Information Assurance and Security - Performance Innovative Task (Secure Mini System)

A small web system for a neighborhood pharmacy: medicines, stock in/out, expiry and low-stock tracking, with 8 security features built in.
Stack: PHP 8 + MySQL/MariaDB (XAMPP), plain HTML/CSS/JS.

## How to install and run (XAMPP, Windows)
1. Install XAMPP. Open the XAMPP Control Panel and **Start** Apache and MySQL.
2. Copy the `pharmastock` folder to `C:\xampp\htdocs\`.
3. Open http://localhost/phpmyadmin -> **Import** tab -> choose `database.sql` -> **Go**.
   (This creates the `pharmastock` database and all tables.)
4. Open http://localhost/pharmastock/setup.php once. It creates the test accounts and sample medicines.
5. **Delete `setup.php`** (it only works once, but it should not stay on a real server).
6. Open http://localhost/pharmastock/ and log in.

If your MySQL root user has a password, change `DB_USER` / `DB_PASS` in `config.php`.
XAMPP already has the `openssl` and `mbstring` PHP extensions turned on, which this system needs.
The app uses Apache `mod_rewrite` for clean URLs; keep the module enabled (it is enabled by default in XAMPP). Pages are available without the `.php` suffix, for example `http://localhost/pharmastock/login`.

**Before using real data:** set the environment variable `PHARMA_KEY` to a long secret (or replace the text in `APP_KEY` in `config.php`). This is the AES encryption key. If you lose it, encrypted data and backups cannot be opened.

## Test accounts
| Username | Password      | Role  |
|----------|---------------|-------|
| admin    | Admin@12345   | Admin |
| staff    | Staff@12345   | Staff |

Accounts created by the Admin must change their temporary password at first login.

## Project structure
```
config.php            settings (database, lockout, timeout, AES key)
database.sql          schema (import first)
setup.php             one-time seed of test accounts and sample data (delete after use)
login.php logout.php dashboard.php medicines.php medicine_form.php medicine_delete.php
stock.php users.php change_password.php audit_view.php backup.php backup_download.php
includes/             db, audit/alerts, security helpers, auth, backup, page layout
assets/               style.css, app.js
backups/              encrypted backups (blocked from the web by .htaccess)
```

## Notes for the security pack
- Supplier contact numbers are the only encrypted field; passwords are hashed (not encrypted) on purpose.
- The system stores no patient data (data minimization, RA 10173).
- Backups are made by the Admin by clicking a button; there is no automatic schedule.
