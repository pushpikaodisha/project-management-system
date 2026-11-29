<?php
require_once 'config/db.php';

$search = trim((string)($_GET['q'] ?? ''));
$statusFilter = trim((string)($_GET['status'] ?? ''));

$sql = "
    SELECT
        p.*,
        COUNT(t.id) AS total_tasks,
        COALESCE(SUM(CASE WHEN t.status = 'Completed' THEN 1 ELSE 0 END), 0) AS completed_tasks
    FROM projects p
    LEFT JOIN tasks t ON t.project_id = p.id
    WHERE 1 = 1
";
$params = [];

if ($search !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.owner LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if (in_array($statusFilter, allowedStatuses(), true)) {
    $sql .= ' AND p.status = ?';
    $params[] = $statusFilter;
}
$sql .= ' GROUP BY p.id ORDER BY p.created_at DESC';

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Projects load error: ' . $e->getMessage());
    exit('Unable to load projects.');
}

$pageTitle = 'Dashboard';
require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Projects Dashboard</h2>
        <a href="project_add.php" class="btn btn-add">Add New Project</a>
    </div>

    <form method="GET" action="index.php" class="filter-form">
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search by project name or owner...">
        <select name="status">
            <option value="">All Statuses</option>
            <?php foreach (allowedStatuses() as $statusOption): ?>
                <option value="<?php echo e($statusOption); ?>" <?php echo $statusFilter === $statusOption ? 'selected' : ''; ?>>
                    <?php echo e($statusOption); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
        <?php if ($search !== '' || $statusFilter !== ''): ?>
            <a href="index.php" class="btn">Reset</a>
        <?php endif; ?>
    </form>

    <?php if (empty($projects)): ?>
        <p>No projects found. <a href="project_add.php">Add your first project</a>.</p>
    <?php else: ?>
        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Owner</th>
                    <th>Tasks</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $project): ?>
                <?php
                    $statusClass = strtolower(str_replace(' ', '-', $project['status']));
                    $totalTasks = (int)$project['total_tasks'];
                    $completedTasks = (int)$project['completed_tasks'];
                    $pct = $totalTasks > 0 ? (int)round(($completedTasks / $totalTasks) * 100) : 0;
                ?>
                <tr>
                    <td data-label="Project"><?php echo e($project['name']); ?></td>
                    <td data-label="Owner"><?php echo e($project['owner']); ?></td>
                    <td data-label="Tasks">
                        <div class="progress-text"><?php echo $completedTasks; ?> / <?php echo $totalTasks; ?> (<?php echo $pct; ?>%)</div>
                        <div class="progress-bar"><div class="progress-fill" style="width: <?php echo $pct; ?>%;"></div></div>
                    </td>
                    <td data-label="Status">
                        <span class="status-badge status-<?php echo e($statusClass); ?>">
                            <?php echo e($project['status']); ?>
                        </span>
                    </td>
                    <td data-label="Created"><?php echo e(date('M j, Y', strtotime($project['created_at']))); ?></td>
                    <td data-label="Actions" class="actions">
                        <a href="tasks.php?project_id=<?php echo (int)$project['id']; ?>" class="btn btn-view">View Tasks</a>
                        <a href="project_edit.php?id=<?php echo (int)$project['id']; ?>" class="btn btn-edit">Edit</a>
                        <form method="POST" action="project_delete.php" class="js-confirm-delete">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                            <input type="hidden" name="id" value="<?php echo (int)$project['id']; ?>">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
