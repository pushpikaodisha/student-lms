# Student LMS

> NIC-Based Campus Management Portal with Installer & Audit Log

![PHP 8+ (MySQLi)](https://img.shields.io/badge/PHP_8%2B_(MySQLi)-1e293b?style=flat-square) ![MySQL 8](https://img.shields.io/badge/MySQL_8-1e293b?style=flat-square) ![Web Installer](https://img.shields.io/badge/Web_Installer-1e293b?style=flat-square) ![Audit Logging](https://img.shields.io/badge/Audit_Logging-1e293b?style=flat-square) ![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

![Student LMS Official Banner](docs/banner.svg)

## 📌 Executive Overview

Web-based campus student management system powered by PHP (MySQLi) and MySQL, complete with a 3-step guided installer (`install.php`), NIC-based authentication, admin password reset, CSV export, and an admin activity audit log.

### Key Features
- NIC-based login for administrators and students with CSRF protection and `password_hash`
- Admin dashboard with student search, profile editing, password reset (`admin/reset_password.php`), and CSV export
- Admin activity audit log (`admin/activity_log.php`) tracking record updates, deletions, and password resets
- Guided 3-step browser installer (`install.php`) with safe `var_export` config generation
- Pre-seeded with admin (`ADMIN123`) and 5 demo student accounts in `database/campus_db.sql`

---

## 🏛️ System Architecture

![Student LMS Architecture Diagram](docs/diagram.svg)

---

## 📷 Live Application Interface

Below is a genuine live capture rendered from the running local application:

![Student LMS Live Interface](docs/preview.png)

---

## 🛠️ Tech Stack

- **PHP 8+ (MySQLi Prepared Statements)**
- **MySQL / MariaDB (InnoDB, utf8mb4)**
- **HTML5 & Responsive CSS3**
- **Font Awesome 6**

---

## 🚀 How to Run

1. **Clone the repository:**
   ```bash
   git clone https://github.com/pushpikaodisha/student-lms.git
   cd student-lms
   ```

2. Run `http://localhost/student-lms/install.php` or import `database/campus_db.sql` into `campus_db` and verify `includes/config.php`.

3. Open `http://localhost/student-lms/` or run `php -S localhost:8000`.

### Demo Accounts (Local Development Only)

| Role | NIC / Username | Password |
|---|---|---|
| Admin | `ADMIN123` | `admin123` |
| Student | `200045123456` | `admin123` |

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
