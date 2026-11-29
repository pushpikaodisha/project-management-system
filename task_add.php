<?php
require_once 'config/db.php';

$projectId = filter_input(INPUT_GET, 'project_id', FILTER_VALIDATE_INT);
if (!$projectId) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare('SELECT id, name FROM projects WHERE id = ? LIMIT 1');
$stmt->execute([$projectId]);
$project = $stmt->fetch();

if (!$project) {
    header('Location: index.php');
    exit();
}

$error = '';
$title = '';
$priority = 'Medium';
$dueDate = '';
$status = 'Pending';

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
            $insert = $pdo->prepare('INSERT INTO tasks (project_id, title, priority, due_date, status) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([$projectId, $title, $priority, $dueDate !== '' ? $dueDate : null, $status]);
            header('Location: tasks.php?project_id=' . $projectId);
            exit();
        } catch (PDOException $e) {
            error_log('Add task error: ' . $e->getMessage());
            $error = 'Unable to create task.';
        }
    }
}

$pageTitle = 'Add Task';
require_once 'includes/header.php';
?>

<div class="card">
    <h2>Add New Task to: <?php echo e($project['name']); ?></h2>

    <?php if ($error !== ''): ?>
        <div class="error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form action="task_add.php?project_id=<?php echo (int)$projectId; ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
        <div class="form-group">
            <label for="title">Task Title</label>
            <input type="text" id="title" name="title" value="<?php echo e($title); ?>" required>
        </div>

        <div class="form-group">
            <label for="priority">Priority</label>
            <select id="priority" name="priority">
                <?php foreach (allowedPriorities() as $opt): ?>
                    <option value="<?php echo e($opt); ?>" <?php echo $priority === $opt ? 'selected' : ''; ?>>
                        <?php echo e($opt); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="due_date">Due Date</label>
            <input type="date" id="due_date" name="due_date" value="<?php echo e($dueDate); ?>">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach (allowedStatuses() as $opt): ?>
                    <option value="<?php echo e($opt); ?>" <?php echo $status === $opt ? 'selected' : ''; ?>>
                        <?php echo e($opt); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-add">Add Task</button>
            <a href="tasks.php?project_id=<?php echo (int)$projectId; ?>" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
