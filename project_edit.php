<?php
require_once 'config/db.php';

$projectId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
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

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $owner = trim((string)($_POST['owner'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $status = normalizeStatus($_POST['status'] ?? 'Pending');

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } elseif ($name === '' || $owner === '') {
        $error = 'Project name and owner are required.';
    } else {
        try {
            $update = $pdo->prepare('UPDATE projects SET name = ?, owner = ?, description = ?, status = ? WHERE id = ?');
            $update->execute([$name, $owner, $description, $status, $projectId]);
            header('Location: index.php');
            exit();
        } catch (PDOException $e) {
            error_log('Edit project error: ' . $e->getMessage());
            $error = 'Unable to update project.';
        }
    }

    $project = array_merge($project, compact('name', 'owner', 'description', 'status'));
}

$pageTitle = 'Edit Project';
require_once 'includes/header.php';
?>

<div class="card">
    <h2>Edit Project</h2>

    <?php if ($error !== ''): ?>
        <div class="error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form action="project_edit.php?id=<?php echo (int)$projectId; ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
        <div class="form-group">
            <label for="name">Project Name</label>
            <input type="text" id="name" name="name" value="<?php echo e($project['name']); ?>" required>
        </div>

        <div class="form-group">
            <label for="owner">Project Owner</label>
            <input type="text" id="owner" name="owner" value="<?php echo e($project['owner']); ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo e($project['description']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach (allowedStatuses() as $opt): ?>
                    <option value="<?php echo e($opt); ?>" <?php echo $project['status'] === $opt ? 'selected' : ''; ?>>
                        <?php echo e($opt); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-edit">Update Project</button>
            <a href="index.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
