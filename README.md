# White House The Gym

Premium Italian luxury fitness club website built for PHP 8, MySQL, Bootstrap 5, and XAMPP.

## Setup

1. Copy the project into `c:\xampp\htdocs\WhiteGym`.
2. Start Apache and MySQL in XAMPP.
3. Create a database named `whitegym` in phpMyAdmin or import the schema from `database/schema.sql`.
4. Update `config/database.php` if your MySQL credentials differ from the XAMPP defaults.
5. Visit `http://localhost/WhiteGym`.

## Core Files

- `includes/bootstrap.php` initializes config, session, database, and auth helpers.
- `includes/functions.php` contains reusable helpers for URLs, CSRF, uploads, and formatting.
- `includes/auth.php` handles login state and role checks.
- `database/schema.sql` defines the full schema for admins, members, plans, payments, trainers, services, gallery, testimonials, inquiries, blog, attendance, progress, notifications, and settings.

## Notes

- The application is prepared for secure authentication, CSRF protection, SQL injection prevention through PDO, password hashing, and safe uploads.
- Login expects active records in `admins`, `members`, or `trainers` with a `password_hash` value.
