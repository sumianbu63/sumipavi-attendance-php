# SumiPavi - Employee Attendance System

A PHP + MySQL web app to manage employees, departments, admins and daily attendance.

**Live website:** http://sumipaviattendance123.great-site.net/login.php

## Features
- Admin login and logout with sessions (every page is protected)
- Dashboard with total counts from the database
- Employees, Departments and Admins: add, view, edit, delete
- Attendance: mark daily attendance and view records
- Monthly attendance report with Print / Save PDF
- Live search, sorting and pagination
- Photo upload (JPG / PNG, under 2 MB)
- Validation: empty fields, wrong input, duplicate Employee ID, email and phone number
- Mobile friendly layout

## Tech Used
PHP 8, MySQL (mysqli prepared statements), HTML, CSS, JavaScript, Laragon, InfinityFree hosting

## Security
- Passwords are stored with `password_hash()` and checked with `password_verify()`
- Prepared statements for database queries
- Output is escaped with `htmlspecialchars()`
- Live database details are kept in `db.config.php`, which is not in GitHub

## Screenshots
All data shown is dummy data.

### Login
![Login](screenshots/login.jpg)

### Dashboard
![Dashboard](screenshots/dashboard.jpg)

### Employees
![Employees](screenshots/employees.jpg)

### Departments
![Departments](screenshots/departments.jpg)

### Attendance Records
![Attendance Records](screenshots/attendance-records.jpg)

## How to Run
1. Copy the project folder to `C:\laragon\www\sumipavi-employee-attendance`
2. Open Laragon and click **Start All**
3. In phpMyAdmin, import `database.sql`, then `departments.sql`
4. In the Laragon terminal, go to the project folder and run `php create_admin.php` to set your own username and password
5. Open http://localhost/sumipavi-employee-attendance/login.php

For live hosting, copy `db.config.example.php` to `db.config.php` on the server and fill in the hosting database details.

## Developed by
**Sumithra** - Internship Project
