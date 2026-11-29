# Student LMS (Campus Management System)

A web-based student management system for private campuses built with PHP (MySQLi), HTML5, CSS3, and MySQL.

## Features

- **Role-Based Authentication**: NIC-based login for administrators and students with `password_hash` verification, session regeneration, and CSRF tokens.
- **Admin Dashboard**: View total students/courses, search by NIC or name, edit student records, reset student passwords (`admin/reset_password.php`), export CSV (`admin/export_students.php`), and review admin audit logs (`admin/activity_log.php`).
- **Student Portal**: Self-registration, personal profile view, and password management.
- **Web Installer**: Guided setup wizard via `install.php`.
- **Responsive UI**: 4-column desktop feature grid and mobile-friendly navigation/tables.

## Setup

1. Clone the repository into your web server document root:
   ```bash
   git clone https://github.com/<username>/student-lms.git
   ```
2. Run `http://localhost/student-lms/install.php` or create database `campus_db` and import [`database/campus_db.sql`](database/campus_db.sql).
3. Configure database credentials in `includes/config.php` (or via `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables; see `includes/config.example.php`).

### Default Accounts (Local Development Only)

- **Admin NIC**: `ADMIN123` / **Password**: `admin123` (change after first login)
- **Demo Student NIC**: e.g. `200045123456` / **Password**: `admin123`

## Directory Structure

```text
/student-lms/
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
└── logout.php
```
