CREATE DATABASE IF NOT EXISTS `project_management`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `project_management`;

CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `status` ENUM('Pending', 'In Progress', 'Completed') NOT NULL DEFAULT 'Pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects` (`name`, `owner`, `description`, `status`)
SELECT 'E-Commerce Storefront Redesign', 'Alex Morgan', 'Modernize checkout flow, product filtering, and mobile UX.', 'In Progress'
WHERE NOT EXISTS (SELECT 1 FROM `projects`);

INSERT INTO `projects` (`name`, `owner`, `description`, `status`)
SELECT 'Campus Portal Migration', 'Sarah Johnson', 'Upgrade legacy student modules to PDO and responsive Bootstrap.', 'Completed'
WHERE (SELECT COUNT(*) FROM `projects`) = 1;

INSERT INTO `projects` (`name`, `owner`, `description`, `status`)
SELECT 'Mobile Inventory Tracker', 'David Lee', 'Barcode scanning workflow and offline sync queue.', 'Pending'
WHERE (SELECT COUNT(*) FROM `projects`) = 2;

INSERT INTO `tasks` (`project_id`, `title`, `priority`, `due_date`, `status`)
SELECT p.id, 'Audit mobile checkout breakpoints', 'High', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'In Progress'
FROM `projects` p WHERE p.name = 'E-Commerce Storefront Redesign'
  AND NOT EXISTS (SELECT 1 FROM `tasks` t WHERE t.project_id = p.id AND t.title = 'Audit mobile checkout breakpoints');

INSERT INTO `tasks` (`project_id`, `title`, `priority`, `due_date`, `status`)
SELECT p.id, 'Implement Stripe webhook handler', 'High', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'Pending'
FROM `projects` p WHERE p.name = 'E-Commerce Storefront Redesign'
  AND NOT EXISTS (SELECT 1 FROM `tasks` t WHERE t.project_id = p.id AND t.title = 'Implement Stripe webhook handler');

INSERT INTO `tasks` (`project_id`, `title`, `priority`, `due_date`, `status`)
SELECT p.id, 'Optimize hero product imagery', 'Medium', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'Completed'
FROM `projects` p WHERE p.name = 'E-Commerce Storefront Redesign'
  AND NOT EXISTS (SELECT 1 FROM `tasks` t WHERE t.project_id = p.id AND t.title = 'Optimize hero product imagery');

INSERT INTO `tasks` (`project_id`, `title`, `priority`, `due_date`, `status`)
SELECT p.id, 'Migrate student schema to InnoDB', 'High', DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'Completed'
FROM `projects` p WHERE p.name = 'Campus Portal Migration'
  AND NOT EXISTS (SELECT 1 FROM `tasks` t WHERE t.project_id = p.id AND t.title = 'Migrate student schema to InnoDB');

INSERT INTO `tasks` (`project_id`, `title`, `priority`, `due_date`, `status`)
SELECT p.id, 'Add CSRF tokens to delete actions', 'Medium', DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'Completed'
FROM `projects` p WHERE p.name = 'Campus Portal Migration'
  AND NOT EXISTS (SELECT 1 FROM `tasks` t WHERE t.project_id = p.id AND t.title = 'Add CSRF tokens to delete actions');

INSERT INTO `tasks` (`project_id`, `title`, `priority`, `due_date`, `status`)
SELECT p.id, 'Design warehouse barcode API', 'Medium', DATE_ADD(CURDATE(), INTERVAL 9 DAY), 'Pending'
FROM `projects` p WHERE p.name = 'Mobile Inventory Tracker'
  AND NOT EXISTS (SELECT 1 FROM `tasks` t WHERE t.project_id = p.id AND t.title = 'Design warehouse barcode API');
