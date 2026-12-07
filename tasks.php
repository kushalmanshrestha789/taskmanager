<?php
require __DIR__ . '/includes/init.php';
require_login();

$userId = $_SESSION['user_id'];

// Filter: all | pending | completed (anything else falls back to "all")
$filter = $_GET['filter'] ?? 'all';
if (!in_array($filter, ['all', 'pending', 'completed'], true)) {
    $filter = 'all';
}

$sql = 'SELECT id, title, description, due_date, is_done FROM tasks WHERE user_id = ?';
if ($filter === 'pending') {
    $sql .= ' AND is_done = 0';
} elseif ($filter === 'completed') {
    $sql .= ' AND is_done = 1';
}
// Unfinished first, then soonest due date (tasks without a date go last)
$sql .= ' ORDER BY is_done ASC, due_date IS NULL, due_date ASC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$tasks = $stmt->fetchAll();

$today = date('Y-m-d');

$pageTitle = 'My tasks';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
    <h1>My tasks</h1>
    <a class="btn primary" href="task_form.php">Add task</a>
</div>

<div class="filters">
    <a href="tasks.php?filter=all"       class="<?= $filter === 'all' ? 'active' : '' ?>">All</a>
    <a href="tasks.php?filter=pending"   class="<?= $filter === 'pending' ? 'active' : '' ?>">Pending</a>
    <a href="tasks.php?filter=completed" class="<?= $filter === 'completed' ? 'active' : '' ?>">Completed</a>
</div>

<?php if (!$tasks): ?>
    <div class="card empty">
        <p>No tasks here yet.</p>
        <a class="btn primary" href="task_form.php">Add your first task</a>
    </div>
<?php endif; ?>

<ul class="task-list">
<?php foreach ($tasks as $task):
    $overdue = !$task['is_done'] && $task['due_date'] && $task['due_date'] < $today;
?>
    <li class="task <?= $task['is_done'] ? 'done' : '' ?> <?= $overdue ? 'overdue' : '' ?>">
        <div class="task-main">
            <h2><?= e($task['title']) ?></h2>
            <?php if ($task['description']): ?>
                <p><?= nl2br(e($task['description'])) ?></p>
            <?php endif; ?>
            <?php if ($task['due_date']): ?>
                <span class="due">
                    <?= $overdue ? 'Overdue: ' : 'Due ' ?><?= e(date('j M Y', strtotime($task['due_date']))) ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="task-actions">
            <form method="post" action="task_action.php">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="filter" value="<?= e($filter) ?>">
                <button type="submit" class="btn small">
                    <?= $task['is_done'] ? 'Mark pending' : 'Mark done' ?>
                </button>
            </form>

            <a class="btn small" href="task_form.php?id=<?= (int) $task['id'] ?>">Edit</a>

            <form method="post" action="task_action.php"
                  onsubmit="return confirm('Delete this task?');">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="filter" value="<?= e($filter) ?>">
                <button type="submit" class="btn small danger">Delete</button>
            </form>
        </div>
    </li>
<?php endforeach; ?>
</ul>
<?php require __DIR__ . '/includes/footer.php'; ?>
