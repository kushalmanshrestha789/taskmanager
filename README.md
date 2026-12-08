# Task Manager (PHP + MySQL)

Live demo: http://kushal-php.infinityfreeapp.com/tasks.php

## Screenshot

![Task Manager login page](assets/login-screen.png)

A small task manager built with plain PHP, PDO and MySQL. No frameworks, just the standard stuff.

Before you run it, copy `includes/config.example.php` to `includes/config.php`
and fill in your database settings.

## Features
- Register, log in, log out
- Add, edit, delete tasks
- Mark tasks done or pending
- Filter by all / pending / completed
- Due dates, with overdue tasks highlighted
- Each user sees only their own tasks

## Security notes
- Passwords hashed with `password_hash()`, checked with `password_verify()`
- PDO prepared statements everywhere, so no SQL injection
- Output escaped with `htmlspecialchars()` (the `e()` helper)
- CSRF token on every POST form
- `session_regenerate_id()` on login
- Every task query checks `user_id`, so users can't touch each other's tasks

## Running it locally
1. Install XAMPP or Laragon (or PHP 8+ and MySQL separately) and start MySQL.
2. Import the database: open phpMyAdmin, go to Import, and choose `schema.sql`.
   Or from a terminal: `mysql -u root -p < schema.sql`
3. Check the credentials in `includes/config.php`.
4. Start the app:
   - XAMPP/Laragon: put this folder inside `htdocs` (or `www`) and open `http://localhost/taskmanager`
   - Or from this folder: `php -S localhost:8000` and open `http://localhost:8000`

## Project structure
```
index.php        redirects to tasks or login
register.php     sign up
login.php        log in
logout.php       log out
tasks.php        list + filter tasks
task_form.php    add / edit a task
task_action.php  toggle done / delete (POST only)
includes/        config, DB connection, helpers, header/footer
assets/style.css styling
schema.sql       database tables
```
