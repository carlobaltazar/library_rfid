# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

ISU Library is a PHP-based library attendance tracking system for Isabela State University. It uses RFID card scanning for student check-in/check-out, tracks library attendance, and provides administrative dashboards for managing students, courses, departments, and audit logs.

## Development Environment

- **Server**: XAMPP (Apache + MySQL/MariaDB)
- **PHP Version**: 8.2+
- **Database**: MySQL (`library_db`)
- **URL**: Access via `http://localhost/isu_library/`

## Common Commands

```bash
# Install PHP dependencies
composer install

# Regenerate autoload files after adding new classes
composer dump-autoload

# Import database schema (run once for setup)
mysql -u root < db.sql
```

## Architecture

### Request Flow
```
index.php → vendor/autoload.php → router.php → controllers/* → views/*
```

### Routing System
Routes are defined in `router.php` as arrays:
- `$protected_routes` - Require authentication (dashboard, students, logs, etc.)
- `$routes` - Public routes (login, rfid, setup)

The router parses the URI, applies middleware for protected routes, and includes the appropriate controller.

### Core Classes (`core/` directory, PSR-4 autoloaded as `Core\`)
- **Auth.php** - Login/logout, session management, password hashing
- **Middleware.php** - `requireAuth()` and `requireGuest()` route guards
- **Student.php** - Student CRUD with course/department JOINs
- **log.php** - Attendance logging with 10-second duplicate buffer
- **Course.php** / **Department.php** - Lookup table management
- **AuditLog.php** - User action tracking

### Database Connection
`Database.php` provides a PDO singleton. Controllers instantiate it and pass to core classes:
```php
$db = new Database();
$student = new Student($db);
```

### View System
- `views/layout.view.php` - Master template with nav, sidebar, footer
- `views/partials/` - Reusable components (head.php, nav.php, side.php, foot.php)
- Individual view files receive variables from controllers

## Key Endpoints

| URI | Controller | Description |
|-----|------------|-------------|
| `/rfid` | rfid.php | **PUBLIC** - RFID scan endpoint, returns JSON |
| `/` | index.php | Dashboard with analytics |
| `/students` | students.php | Student CRUD |
| `/logs` | logs.php | Attendance log viewer |
| `/courses` | courses.php | Course management |
| `/departments` | departments.php | Department management |
| `/audit-logs` | audit_logs.php | System audit trail |

## Database Schema

Main tables in `library_db`:
- **users** - Admin accounts (email, hashed password)
- **students** - Student records with RFID, course_id, department_id
- **logs** - Attendance entries (student_id, timestamp, type: in/out)
- **courses** / **departments** - Lookup tables
- **audit_logs** - Admin action history

## Important Patterns

### Controller Pattern
```php
Middleware::requireAuth();
$db = new Database();
$model = new SomeModel($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission
}

// Load view
require 'views/some.view.php';
```

### RFID Scanning Logic (`controllers/rfid.php`)
- Accepts POST with RFID code
- 10-second buffer prevents duplicate scans
- Auto-detects time-in vs time-out based on last log type
- Returns JSON with student info and log status

### Security
- Prepared statements (PDO named parameters) for all queries
- `htmlspecialchars()` for output encoding in views
- bcrypt password hashing via `PASSWORD_DEFAULT`
- Session-based authentication

## Frontend Libraries (in `assets/vendor/`)
- Bootstrap 5 - UI framework
- DataTables - Interactive tables
- Chart.js - Dashboard charts
- jQuery - DOM manipulation
- Font Awesome 6 - Icons

## Sub-Application

`inventory-app/` contains a separate inventory management system with its own config and pages.
