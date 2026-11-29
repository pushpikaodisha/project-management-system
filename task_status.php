<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $taskId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);
    $status = normalizeStatus($_POST['status'] ?? 'Pending');

    if ($taskId) {
        $stmt = $pdo->prepare('UPDATE tasks SET status = ? WHERE id = ?');
        $stmt->execute([$status, $taskId]);
    }

    if ($projectId) {
        header('Location: tasks.php?project_id=' . $projectId . '&view=kanban');
        exit();
    }
}

header('Location: index.php');
exit();
