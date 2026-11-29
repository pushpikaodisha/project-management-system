<?php
require_once 'config/db.php';

$taskId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$taskId) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ? LIMIT 1');
$stmt->execute([$taskId]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: index.php');
    exit();
}

$pStmt = $pdo->prepare('SELECT id, name FROM projects WHERE id = ? LIMIT 1');
$pStmt->execute([(int)$task['project_id']]);
$project = $pStmt->fetch();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string)($_POST['title'] ?? ''));
    $priority = normalizePriority($_POST['priority'] ?? 'Medium');
    $dueDate = trim((string)($_POST['due_date'] ?? ''));
    $status = normalizeStatus($_POST['status'] ?? 'Pending');

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } elseif ($title === '') {
        $error = 'Task title is required.';
    } else {
        try {
            $update = $pdo->prepare('UPDATE tasks SET title = ?, priority = ?, due_date = ?, status = ? WHERE id = ?');
            $update->execute([$title, $priority, $dueDate !== '' ? $dueDate : null, $status, $taskId]);
            header('Location: tasks.php?project_id=' . (int)$task['project_id']);
            exit();
        } catch (PDOException $e) {
            error_log('Edit task error: ' . $e->getMessage());
            $error = 'Unable to update task.';
        }
    }

    $task['title'] = $title;
    $task['priority'] = $priority;
    $task['due_date'] = $dueDate;
    $task['status'] = $status;
}

$pageTitle = 'Edit Task';
require_once 'includes/header.php';
?>

<div class="card">
    <h2>Edit Task for: <?php echo e($project['name'] ?? 'Project'); ?></h2>

    <?php if ($error !== ''): ?>
        <div class="error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form action="task_edit.php?id=<?php echo (int)$taskId; ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
        <div class="form-group">
            <label for="title">Task Title</label>
            <input type="text" id="title" name="title" value="<?php echo e($task['title']); ?>" required>
        </div>

        <div class="form-group">
            <label for="priority">Priority</label>
            <select id="priority" name="priority">
                <?php foreach (allowedPriorities() as $opt): ?>
                    <option value="<?php echo e($opt); ?>" <?php echo ($task['priority'] ?? 'Medium') === $opt ? 'selected' : ''; ?>>
                        <?php echo e($opt); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="due_date">Due Date</label>
            <input type="date" id="due_date" name="due_date" value="<?php echo e($task['due_date'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach (allowedStatuses() as $opt): ?>
                    <option value="<?php echo e($opt); ?>" <?php echo $task['status'] === $opt ? 'selected' : ''; ?>>
                        <?php echo e($opt); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-edit">Update Task</button>
            <a href="tasks.php?project_id=<?php echo (int)$task['project_id']; ?>" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
