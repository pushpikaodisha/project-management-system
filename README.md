# Project Management System

A lightweight project and task tracking web application built with **PHP (PDO)** and **MySQL**, supporting both Table and Kanban Board workflows.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Responsive-1572B6?style=flat-square&logo=css3&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## Preview

![Project Management System Preview](docs/preview.png)

## Key Features

- **Project Dashboard & Progress Tracking**: Create, edit, search, filter by status, and view visual `%` task completion progress bars per project.
- **Table & Kanban Board Views**: Switch between structured table view and a 3-column Kanban board (`Pending`, `In Progress`, `Completed`) with one-click status moves (`task_status.php`).
- **Task Priorities & Due Dates**: `Low`, `Medium`, and `High` priority badges plus automatic overdue date highlighting.
- **Security & Mobile UX**: CSRF-protected POST mutations, PDO prepared statements, XSS output escaping, and stacked card tables on mobile (`<= 768px`).
- **Demo Seed Data**: Pre-seeded with 3 sample projects and 6 tasks in [`database.sql`](database.sql).

## Tech Stack

- **Backend**: PHP 8+ (PDO)
- **Database**: MySQL / MariaDB (`InnoDB`, `utf8mb4`)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript

## Quick Start

1. Clone the repository:
   ```bash
   git clone https://github.com/pushpikaodisha/project-management-system.git
   ```
2. Import [`database.sql`](database.sql) or visit `http://localhost/project-management-system/install.php`.
3. Configure credentials in `config/db.php` (or set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables; see [`config/db.example.php`](config/db.example.php)).
4. Open `http://localhost/project-management-system/` (or run `php -S localhost:8000`).

## Project Structure

```text
project-management-system/
├── config/
│   ├── db.example.php
│   └── db.php
├── css/
│   └── style.css
├── docs/
│   └── preview.png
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

## License

This project is licensed under the [MIT License](LICENSE).
