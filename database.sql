-- SumiPavi - Employee Attendance System (MySQL / InfinityFree Ready)

CREATE DATABASE IF NOT EXISTS sumipavi_attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sumipavi_attendance;
SET NAMES utf8mb4;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) DEFAULT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('Super Admin', 'HR Admin', 'Supervisor') DEFAULT 'HR Admin',
  status ENUM('Active', 'Inactive') DEFAULT 'Active',
  created_at DATE NOT NULL,
  last_login_at VARCHAR(40) DEFAULT NULL,
  photo VARCHAR(100) DEFAULT NULL
);

CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_code VARCHAR(20) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT '',
  department VARCHAR(80) NOT NULL,
  designation VARCHAR(120) NOT NULL,
  shift VARCHAR(40) NOT NULL,
  joining_date DATE NOT NULL,
  status ENUM('Active', 'Inactive') DEFAULT 'Active',
  remarks VARCHAR(255) DEFAULT '',
  photo VARCHAR(100) DEFAULT NULL
);

CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('Present', 'Late', 'Leave', 'Absent') NOT NULL,
  check_in VARCHAR(10) DEFAULT '',
  check_out VARCHAR(10) DEFAULT '',
  notes VARCHAR(255) DEFAULT '',
  marked_by VARCHAR(100) DEFAULT '',
  UNIQUE KEY uq_emp_date (employee_id, attendance_date),
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

INSERT INTO admins (id, full_name, email, password_hash, role, status, created_at, last_login_at) VALUES
  (1, 'Sumithra', 'admin@sumipavi.com', '!', 'Super Admin', 'Active', '2026-08-24', '22 Dec 2026'),
  (2, 'Pavithra R.', 'pavi@sumipavi.com', '!', 'HR Admin', 'Active', '2026-09-18', '21 Dec 2026'),
  (3, 'Karthik Selvan', 'karthik.ops@sumipavi.com', '!', 'Supervisor', 'Active', '2026-10-25', '20 Dec 2026');

INSERT INTO employees (id, employee_code, full_name, email, phone, department, designation, shift, joining_date, status) VALUES
  (1, 'SP-101', 'Aravind Kumar', 'aravind@sumipavi.com', '+91 98401 22314', 'Engineering', 'Frontend Developer', '09:00 – 18:00', '2024-03-11', 'Active'),
  (2, 'SP-102', 'Divya Bharathi', 'divya@sumipavi.com', '+91 98402 33918', 'Design', 'UI/UX Designer', '09:30 – 18:30', '2024-05-20', 'Active'),
  (3, 'SP-103', 'Vigneshwaran M', 'vignesh@sumipavi.com', '+91 98403 88218', 'Engineering', 'Backend Engineer', '09:00 – 18:00', '2023-11-04', 'Active'),
  (4, 'SP-104', 'Keerthana S', 'keerthana@sumipavi.com', '+91 97901 66412', 'Human Resources', 'HR Executive', '09:30 – 18:30', '2024-08-01', 'Active'),
  (5, 'SP-105', 'Surya Prakash', 'surya@sumipavi.com', '+91 98405 44399', 'Operations', 'Operations Lead', '09:00 – 18:00', '2023-09-18', 'Active'),
  (6, 'SP-106', 'Nivetha Raj', 'nivetha@sumipavi.com', '+91 98845 77102', 'Finance', 'Accounts Analyst', '09:30 – 18:30', '2024-02-05', 'Active'),
  (7, 'SP-107', 'Pradeep Natarajan', 'pradeep@sumipavi.com', '+91 95661 31298', 'Sales', 'Account Executive', '13:00 – 22:00', '2024-09-02', 'Active'),
  (8, 'SP-108', 'Ananya Sundar', 'ananya@sumipavi.com', '+91 98408 88101', 'Engineering', 'QA Engineer', '09:00 – 18:00', '2025-01-13', 'Active'),
  (9, 'SP-109', 'Harish Balaji', 'harish@sumipavi.com', '+91 98941 14788', 'Operations', 'Shift Coordinator', '13:00 – 22:00', '2024-10-08', 'Active'),
  (10, 'SP-110', 'Meenakshi Iyer', 'meenakshi@sumipavi.com', '+91 98412 98876', 'Design', 'Content Designer', '09:30 – 18:30', '2025-03-04', 'Active');

INSERT INTO attendance (id, employee_id, attendance_date, status, check_in, check_out, notes, marked_by) VALUES
  (1, 1, '2026-12-22', 'Present', '08:57', '18:10', '', 'Sumithra'),
  (2, 2, '2026-12-22', 'Present', '09:22', '18:31', '', 'Sumithra'),
  (3, 3, '2026-12-22', 'Late', '09:52', '18:45', 'Traffic delay reported', 'Sumithra'),
  (4, 4, '2026-12-22', 'Present', '09:22', '18:31', '', 'Sumithra'),
  (5, 5, '2026-12-22', 'Present', '08:57', '18:10', '', 'Sumithra'),
  (6, 6, '2026-12-22', 'Present', '09:22', '18:31', '', 'Sumithra'),
  (7, 7, '2026-12-22', 'Leave', '', '', 'Approved casual leave', 'Sumithra'),
  (8, 8, '2026-12-22', 'Present', '08:57', '18:10', '', 'Sumithra'),
  (9, 9, '2026-12-22', 'Absent', '', '', 'Uninformed absence', 'Sumithra'),
  (10, 10, '2026-12-22', 'Present', '09:22', '18:31', '', 'Sumithra');

