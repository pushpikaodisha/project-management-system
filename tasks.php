<?php
require_once 'config/db.php';

$projectId = filter_input(INPUT_GET, 'project_id', FILTER_VALIDATE_INT);
if (!$projectId) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ? LIMIT 1');
$stmt->execute([$projectId]);
$project = $stmt->fetch();

if (!$project) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE project_id = ? ORDER BY FIELD(priority, 'High', 'Medium', 'Low'), created_at DESC");
$stmt->execute([$projectId]);
$tasks = $stmt->fetchAll();

$viewMode = ($_GET['view'] ?? 'table') === 'kanban' ? 'kanban' : 'table';
$grouped = ['Pending' => [], 'In Progress' => [], 'Completed' => []];
foreach ($tasks as $t) {
    $grouped[$t['status']][] = $t;
}

$pageTitle = 'Tasks - ' . $project['name'];
require_once 'includes/header.php';
$projectStatusClass = strtolower(str_replace(' ', '-', $project['status']));
$today = date('Y-m-d');
?>

<div class="card">
    <div class="card-header">
        <h2>Tasks for: <?php echo e($project['name']); ?></h2>
        <div class="actions">
            <a href="tasks.php?project_id=<?php echo (int)$projectId; ?>&view=table" class="btn <?php echo $viewMode === 'table' ? 'btn-view' : ''; ?>">Table</a>
            <a href="tasks.php?project_id=<?php echo (int)$projectId; ?>&view=kanban" class="btn <?php echo $viewMode === 'kanban' ? 'btn-view' : ''; ?>">Kanban</a>
            <a href="task_add.php?project_id=<?php echo (int)$projectId; ?>" class="btn btn-add">Add New Task</a>
        </div>
    </div>

    <div class="project-info">
        <strong>Owner:</strong> <?php echo e($project['owner']); ?> |
        <strong>Status:</strong>
        <span class="status-badge status-<?php echo e($projectStatusClass); ?>">
            <?php echo e($project['status']); ?>
        </span>
    </div>

    <?php if (empty($tasks)): ?>
        <p>No tasks found for this project. <a href="task_add.php?project_id=<?php echo (int)$projectId; ?>">Add your first task</a>.</p>
    <?php elseif ($viewMode === 'kanban'): ?>
        <div class="kanban-board">
            <?php foreach (allowedStatuses() as $colStatus): ?>
                <div class="kanban-column">
                    <h3><?php echo e($colStatus); ?> (<?php echo count($grouped[$colStatus]); ?>)</h3>
                    <?php foreach ($grouped[$colStatus] as $task): ?>
                        <?php
                            $priority = $task['priority'] ?? 'Medium';
                            $dueDate = $task['due_date'] ?? null;
                            $isOverdue = $dueDate && $dueDate < $today && $task['status'] !== 'Completed';
                        ?>
                        <div class="kanban-card <?php echo $isOverdue ? 'overdue' : ''; ?>">
                            <div class="kanban-card-top">
                                <span class="priority-badge priority-<?php echo e(strtolower($priority)); ?>"><?php echo e($priority); ?></span>
                                <?php if ($dueDate): ?>
                                    <small class="<?php echo $isOverdue ? 'text-overdue' : ''; ?>">Due <?php echo e($dueDate); ?></small>
                                <?php endif; ?>
                            </div>
                            <p class="kanban-title"><?php echo e($task['title']); ?></p>
                            <div class="kanban-actions">
                                <?php foreach (allowedStatuses() as $targetStatus): ?>
                                    <?php if ($targetStatus !== $colStatus): ?>
                                        <form method="POST" action="task_status.php">
                                            <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                            <input type="hidden" name="id" value="<?php echo (int)$task['id']; ?>">
                                            <input type="hidden" name="project_id" value="<?php echo (int)$projectId; ?>">
                                            <input type="hidden" name="status" value="<?php echo e($targetStatus); ?>">
                                            <button type="submit" class="btn-mini">&rarr; <?php echo e($targetStatus); ?></button>
                                        </form>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Task Title</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                <?php
                    $taskStatusClass = strtolower(str_replace(' ', '-', $task['status']));
                    $priority = $task['priority'] ?? 'Medium';
                    $dueDate = $task['due_date'] ?? null;
                    $isOverdue = $dueDate && $dueDate < $today && $task['status'] !== 'Completed';
                ?>
                <tr>
                    <td data-label="Task"><?php echo e($task['title']); ?></td>
                    <td data-label="Priority"><span class="priority-badge priority-<?php echo e(strtolower($priority)); ?>"><?php echo e($priority); ?></span></td>
                    <td data-label="Due Date" class="<?php echo $isOverdue ? 'text-overdue' : ''; ?>"><?php echo $dueDate ? e($dueDate) . ($isOverdue ? ' (Overdue)' : '') : '-'; ?></td>
                    <td data-label="Status">
                        <span class="status-badge status-<?php echo e($taskStatusClass); ?>">
                            <?php echo e($task['status']); ?>
                        </span>
                    </td>
                    <td data-label="Actions" class="actions">
                        <a href="task_edit.php?id=<?php echo (int)$task['id']; ?>" class="btn btn-edit">Edit</a>
                        <form method="POST" action="task_delete.php" class="js-confirm-delete">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                            <input type="hidden" name="id" value="<?php echo (int)$task['id']; ?>">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>

    <div class="back-link">
        <a href="index.php" class="btn">&larr; Back to Projects</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
