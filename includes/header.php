<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' | Project Management' : 'Project Management System'; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a href="index.php" class="brand">Project Management System</a>
        <nav>
            <a href="index.php">Projects</a>
            <a href="project_add.php">+ New Project</a>
        </nav>
    </div>
</header>
<main class="container">
