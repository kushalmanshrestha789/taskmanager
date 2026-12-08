<?php
require __DIR__ . '/includes/init.php';

if (is_logged_in()) {
    redirect('tasks.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true); // regen id on login, avoids session fixation
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect('tasks.php');
    }

    // same error no matter what failed, so you can't tell if the email exists
    $error = 'Email or password is incorrect.';
}

$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<div class="card narrow">
    <h1>Log in</h1>

    <?php if ($error): ?>
        <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" value="<?= e($email) ?>" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn primary">Log in</button>
    </form>
    <p class="muted">New here? <a href="register.php">Create an account</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
