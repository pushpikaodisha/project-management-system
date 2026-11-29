<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $projectId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($projectId) {
        $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
        $stmt->execute([$projectId]);
    }
}

header('Location: index.php');
exit();
