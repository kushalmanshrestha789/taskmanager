<?php
require __DIR__ . '/includes/init.php';
require_login();

$userId = $_SESSION['user_id'];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$task = ['title' => '', 'description' => '', 'due_date' => ''];

// Editing: load the task, but ONLY if it belongs to the logged-in user.
if ($id) {
    $stmt = $pdo->prepare('SELECT title, description, due_date FROM tasks WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
    $found = $stmt->fetch();
    if (!$found) {
        set_flash('Task not found.', 'error');
        redirect('tasks.php');
    }
    $task = $found;
    $task['due_date'] = $task['due_date'] ?? '';
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $task['title']       = trim($_POST['title'] ?? '');
    $task['description'] = trim($_POST['description'] ?? '');
    $task['due_date']    = trim($_POST['due_date'] ?? '');

    if ($task['title'] === '' || mb_strlen($task['title']) > 100) {
        $errors[] = 'Enter a title (up to 100 characters).';
    }
    if ($task['due_date'] !== '' && !is_valid_date($task['due_date'])) {
        $errors[] = 'Enter a valid due date.';
    }

    if (!$errors) {
        $desc = $task['description'] === '' ? null : $task['description'];
        $due  = $task['due_date'] === '' ? null : $task['due_date'];

        if ($id) {
            $stmt = $pdo->prepare(
                'UPDATE tasks SET title = ?, description = ?, due_date = ? WHERE id = ? AND user_id = ?'
            );
            $stmt->execute([$task['title'], $desc, $due, $id, $userId]);
            set_flash('Task updated.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO tasks (user_id, title, description, due_date) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$userId, $task['title'], $desc, $due]);
            set_flash('Task added.');
        }
        redirect('tasks.php');
    }
}

$pageTitle = $id ? 'Edit task' : 'Add task';
require __DIR__ . '/includes/header.php';
?>
<div class="card narrow">
    <h1><?= $id ? 'Edit task' : 'Add task' ?></h1>

    <?php foreach ($errors as $error): ?>
        <div class="flash error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form method="post">
        <?= csrf_field() ?>
        <label>Title
            <input type="text" name="title" value="<?= e($task['title']) ?>" required maxlength="100">
        </label>
        <label>Description (optional)
            <textarea name="description" rows="4"><?= e($task['description']) ?></textarea>
        </label>
        <label>Due date (optional)
            <input type="date" name="due_date" value="<?= e($task['due_date']) ?>">
        </label>
        <div class="row">
            <button type="submit" class="btn primary">Save task</button>
            <a class="btn" href="tasks.php">Cancel</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
