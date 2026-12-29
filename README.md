# 🟢 SumiPavi - Employee Attendance System

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![CSS](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)

A web app to manage employees, departments and daily attendance, with a secure admin login.

## 🌐 Open Website
👉 **[Click here to open](http://localhost/sumipavi-employee-attendance/login.php)**
*(Runs locally with Laragon)*

## ✨ Features
| Module | What it does |
|---|---|
| 🔐 Admin Login | Username and password sign in |
| 📊 Dashboard | Attendance overview |
| 👨‍💼 Employees | Add, view, edit, delete |
| 🏢 Departments | Add, view, edit, delete |
| 🛡️ Admins | Add, view, edit, delete |
| 🗓️ Attendance | Mark and view records |
| 🔍 Search | Results from PHP with JavaScript `fetch`, no page reload |
| 🖼️ Employee & Admin Photo | JPG / PNG upload, under 2 MB |

## 🔒 Security
- Passwords hashed with `password_hash()`
- Login checked with `password_verify()`
- Sessions protect every page
- Prepared statements for database queries
- Output escaped with `htmlspecialchars()`

## ⚙️ Setup
1. Copy the folder to `C:\laragon\www\sumipavi-employee-attendance`
2. Open Laragon and click **Start All**
3. **New setup:** import `database.sql`, then `departments.sql`
4. **Existing database:** run `add-username.sql` once
5. Run `php create_admin.php`
6. Open the website link above

## 📁 Main Files
| File | Purpose |
|---|---|
| `login.php` | Admin sign in |
| `logout.php` | End session |
| `auth.php` | Page protection |
| `create_admin.php` | Create admin user |
| `db.php` | Database connection |

## 👩‍💻 Developed by
**Sumithra** - Internship Project
