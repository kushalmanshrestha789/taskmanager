<?php
// Handles "toggle done" and "delete". Only accepts POST requests.
require __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('tasks.php');
}
verify_csrf();

$userId = $_SESSION['user_id'];
$id     = (int) ($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
$filter = $_POST['filter'] ?? 'all';
if (!in_array($filter, ['all', 'pending', 'completed'], true)) {
    $filter = 'all';
}

// "AND user_id = ?" means you can never change someone else's task.
if ($action === 'toggle') {
    $stmt = $pdo->prepare('UPDATE tasks SET is_done = 1 - is_done WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
} elseif ($action === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
    set_flash('Task deleted.');
}

redirect('tasks.php?filter=' . $filter);
