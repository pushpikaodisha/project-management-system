<?php
require_once 'config/db.php';

$error = '';
$name = '';
$owner = '';
$description = '';
$status = 'Pending';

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
            $stmt = $pdo->prepare('INSERT INTO projects (name, owner, description, status) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $owner, $description, $status]);
            header('Location: index.php');
            exit();
        } catch (PDOException $e) {
            error_log('Add project error: ' . $e->getMessage());
            $error = 'Unable to create project.';
        }
    }
}

$pageTitle = 'Add Project';
require_once 'includes/header.php';
?>

<div class="card">
    <h2>Add New Project</h2>

    <?php if ($error !== ''): ?>
        <div class="error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form action="project_add.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
        <div class="form-group">
            <label for="name">Project Name</label>
            <input type="text" id="name" name="name" value="<?php echo e($name); ?>" required>
        </div>

        <div class="form-group">
            <label for="owner">Project Owner</label>
            <input type="text" id="owner" name="owner" value="<?php echo e($owner); ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo e($description); ?></textarea>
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
            <button type="submit" class="btn btn-add">Add Project</button>
            <a href="index.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
