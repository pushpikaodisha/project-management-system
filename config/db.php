<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'project_management';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Project Management DB error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Run install.php or check config/db.php.');
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function allowedStatuses(): array
{
    return ['Pending', 'In Progress', 'Completed'];
}

function normalizeStatus(?string $status): string
{
    $candidate = trim((string)$status);
    return in_array($candidate, allowedStatuses(), true) ? $candidate : 'Pending';
}

function allowedPriorities(): array
{
    return ['Low', 'Medium', 'High'];
}

function normalizePriority(?string $priority): string
{
    $candidate = trim((string)$priority);
    return in_array($candidate, allowedPriorities(), true) ? $candidate : 'Medium';
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return !empty($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}
