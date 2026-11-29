# Project Management System

> Project & Task Tracker with Table, Kanban Board & Priority Alerts

![PHP 8+ (PDO)](https://img.shields.io/badge/PHP_8%2B_(PDO)-1e293b?style=flat-square) ![MySQL 8](https://img.shields.io/badge/MySQL_8-1e293b?style=flat-square) ![Kanban Board](https://img.shields.io/badge/Kanban_Board-1e293b?style=flat-square) ![Responsive CSS3](https://img.shields.io/badge/Responsive_CSS3-1e293b?style=flat-square) ![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

![Project Management System Official Banner](docs/banner.svg)

## 📌 Executive Overview

Project and task management application built with PHP (PDO) and MySQL, offering visual `%` task completion progress bars, switchable Table and Kanban Board views, task priorities, due dates, and overdue alerts.

### Key Features
- Project dashboard with search, status filtering, and live `%` task completion progress bars
- Dual Table and 3-column Kanban Board views (`tasks.php?view=kanban`) with one-click status moves (`task_status.php`)
- Task priority badges (`Low`, `Medium`, `High`), due dates, and automatic overdue highlighting
- CSRF-protected POST actions, PDO prepared statements, and mobile stacked card tables (`<= 768px`)
- Pre-seeded with 3 demo projects and 6 tasks in `database.sql`

---

## 🏛️ System Architecture

![Project Management System Architecture Diagram](docs/diagram.svg)

---

## 📷 Live Application Interface

Below is a genuine live capture rendered from the running local application:

![Project Management System Live Interface](docs/preview.png)

---

## 🛠️ Tech Stack

- **PHP 8+ (PDO)**
- **MySQL / MariaDB (InnoDB)**
- **HTML5 & Responsive CSS3**
- **Vanilla JavaScript**

---

## 🚀 How to Run

1. **Clone the repository:**
   ```bash
   git clone https://github.com/pushpikaodisha/project-management-system.git
   cd project-management-system
   ```

2. Import `database.sql` into MySQL or run `install.php`, and verify `config/db.php`.

3. Open `http://localhost/project-management-system/` or run `php -S localhost:8000`.

---

## 👨‍💻 Author & Lead Maintainer

<table>
  <tr>
    <td align="center" width="150" valign="middle">
      <a href="https://github.com/pushpikaodisha">
        <img src="https://github.com/pushpikaodisha.png" width="105" height="105" style="border-radius: 50%;" alt="Pushpika Odisha" />
      </a>
      <br /><br />
      <b>Pushpika Odisha</b><br />
      <sub><i>Full-Stack Engineer</i></sub>
    </td>
    <td valign="top">
      <p>
        Designed, engineered, and maintained by <b>Pushpika Odisha</b>. Full-Stack Engineer focused on building scalable web architectures, robust backend systems, and responsive, high-performance digital experiences.
      </p>
      <p>
        <a href="https://github.com/pushpikaodisha"><img src="https://img.shields.io/badge/GitHub-pushpikaodisha-181717?style=flat-square&amp;logo=github&amp;logoColor=white" alt="GitHub Profile" /></a>
        <a href="mailto:pushpikaodisha.contact@gmail.com"><img src="https://img.shields.io/badge/Email-pushpikaodisha.contact%40gmail.com-EA4335?style=flat-square&amp;logo=gmail&amp;logoColor=white" alt="Contact Email" /></a>
        <a href="https://github.com/pushpikaodisha?tab=repositories"><img src="https://img.shields.io/badge/Portfolio-Featured_Repositories-2563EB?style=flat-square&amp;logo=codeforces&amp;logoColor=white" alt="Portfolio" /></a>
      </p>
    </td>
  </tr>
</table>

---

## 📄 License

Distributed under the **MIT License**.
