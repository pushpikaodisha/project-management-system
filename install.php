<?php
$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'project_management';

if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbname)) {
    exit('Invalid database name.');
}

try {
    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbname}`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `projects` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `owner` VARCHAR(255) NOT NULL,
            `description` TEXT NULL,
            `status` ENUM('Pending', 'In Progress', 'Completed') NOT NULL DEFAULT 'Pending',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `tasks` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `project_id` INT UNSIGNED NOT NULL,
            `title` VARCHAR(255) NOT NULL,
            `priority` ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'Medium',
            `due_date` DATE NULL,
            `status` ENUM('Pending', 'In Progress', 'Completed') NOT NULL DEFAULT 'Pending',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_tasks_project`
              FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    echo '<h2>Installation completed successfully!</h2>';
    echo '<p>You can now <a href="index.php">access the application</a>.</p>';
} catch (PDOException $e) {
    error_log('Installer error: ' . $e->getMessage());
    http_response_code(500);
    exit('Installation failed. Check your database credentials and try again.');
}
