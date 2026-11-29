<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
    header('Location: index.php');
    exit();
}

$taskId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$taskId) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare('SELECT project_id FROM tasks WHERE id = ? LIMIT 1');
$stmt->execute([$taskId]);
$task = $stmt->fetch();

if ($task) {
    $del = $pdo->prepare('DELETE FROM tasks WHERE id = ?');
    $del->execute([$taskId]);
    header('Location: tasks.php?project_id=' . (int)$task['project_id']);
    exit();
}

header('Location: index.php');
exit();
