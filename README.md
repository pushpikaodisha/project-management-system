# Simple Project Management System

A lightweight project and task management system built with PHP (PDO) and MySQL.

## Features

- Project CRUD (Create, Read, Update, Delete) with visual `%` task completion progress bars
- Task management with Table and Kanban Board (`?view=kanban`) views + quick status transitions (`task_status.php`)
- Task priorities (`Low`, `Medium`, `High`), due dates, and overdue highlighting
- Search by project name/owner and filter by status
- CSRF-protected POST actions, PDO prepared statements, XSS output escaping, and mobile card layout
- Pre-seeded with 3 demo projects and 6 sample tasks in `database.sql`

## Tech Stack

- PHP 8+ (PDO)
- MySQL / MariaDB (`InnoDB`, `utf8mb4`)
- HTML5, CSS3, JavaScript

## Installation

1. Clone the repository into your web server document root (`htdocs` or `www`):
   ```bash
   git clone https://github.com/<username>/project-management-system.git
   ```
2. Ensure your MySQL server is running.
3. Run the installation script at `http://localhost/project-management-system/install.php` or import [`database.sql`](database.sql).
4. Access the application at `http://localhost/project-management-system/`.

## Database Configuration

Default credentials are read from environment variables (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) or fall back in `config/db.php` (see `config/db.example.php`):

```php
$host = 'localhost';
$dbname = 'project_management';
$username = 'root';
$password = '';
```

## File Structure

```text
project-management-system/
├── config/
│   ├── db.php
│   └── db.example.php
├── css/
│   └── style.css
├── includes/
│   ├── footer.php
│   └── header.php
├── js/
│   └── script.js
├── database.sql
├── index.php
├── install.php
├── project_add.php
├── project_delete.php
├── project_edit.php
├── README.md
├── task_add.php
├── task_delete.php
├── task_edit.php
├── task_status.php
└── tasks.php
```
