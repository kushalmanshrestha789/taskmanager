<?php $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Task Manager') ?> | Task Manager</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">Task Manager</a>
    <?php if (is_logged_in()): ?>
        <nav>
            <span class="who">Hi, <?= e($_SESSION['user_name']) ?></span>
            <a href="tasks.php">My tasks</a>
            <a href="logout.php">Log out</a>
        </nav>
    <?php else: ?>
        <nav>
            <a href="login.php">Log in</a>
            <a href="register.php">Register</a>
        </nav>
    <?php endif; ?>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
