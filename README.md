# Student LMS

A web-based student management system for private campuses built with **PHP (MySQLi)**, **MySQL**, **HTML5**, and **CSS3**, including a guided web installer and admin audit logging.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Responsive-1572B6?style=flat-square&logo=css3&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## Preview

![Student LMS Preview](docs/preview.png)

## Key Features

- **NIC-Based Authentication**: Secure login for administrators and students with `password_hash`, session regeneration, and CSRF tokens.
- **Admin Controls**: Student statistics dashboard, search by NIC/name, record editing, admin password reset (`admin/reset_password.php`), CSV export (`admin/export_students.php`), and activity audit log (`admin/activity_log.php`).
- **Student Self-Service**: Registration, profile view, and password updates.
- **Guided Installer**: Browser-based setup wizard via `install.php`.
- **Demo Seed Data**: Pre-seeded with an admin account, 5 sample student records, and an initial audit entry in [`database/campus_db.sql`](database/campus_db.sql).

## Tech Stack

- **Backend**: PHP 8+ (`mysqli` prepared statements)
- **Database**: MySQL / MariaDB (`InnoDB`, `utf8mb4`)
- **Frontend**: HTML5, CSS3, Font Awesome 6

## Quick Start

1. Clone the repository into your web server root:
   ```bash
   git clone https://github.com/pushpikaodisha/student-lms.git
   ```
2. Run `http://localhost/student-lms/install.php` or create database `campus_db` and import [`database/campus_db.sql`](database/campus_db.sql).
3. Update credentials in `includes/config.php` if needed (see [`includes/config.example.php`](includes/config.example.php)).
4. Open `http://localhost/student-lms/`.

### Demo Accounts (Local Development Only)

| Role | NIC / Username | Password |
|---|---|---|
| Admin | `ADMIN123` | `admin123` |
| Student | `200045123456` | `admin123` |

## Project Structure

```text
student-lms/
├── admin/
│   ├── activity_log.php
│   ├── dashboard.php
│   ├── delete_student.php
│   ├── export_students.php
│   ├── reset_password.php
│   ├── search_student.php
│   └── update_student.php
├── assets/
│   └── css/style.css
├── database/
│   └── campus_db.sql
├── docs/
│   └── preview.png
├── includes/
│   ├── config.php
│   ├── config.example.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── student/
│   ├── change_password.php
│   ├── profile.php
│   └── register.php
├── index.php
├── install.php
├── login.php
├── logout.php
└── README.md
```

## License

This project is licensed under the [MIT License](LICENSE).
