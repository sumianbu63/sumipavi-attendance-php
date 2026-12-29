<?php
// Loads data from MySQL (file name kept so existing includes keep working)
require_once __DIR__ . '/../db.php';

// Adds the photo columns once on an older database (same as add-photo.sql)
foreach (['employees', 'admins'] as $table) {
    if ($conn->query("SHOW COLUMNS FROM $table LIKE 'photo'")->num_rows === 0) {
        $conn->query("ALTER TABLE $table ADD COLUMN photo VARCHAR(100) DEFAULT NULL");
    }
}

function loadAdmins(mysqli $conn): array {
    return $conn->query(
        "SELECT id, full_name, email, role, status, photo,
                DATE_FORMAT(created_at, '%d %b %Y') AS created_at,
                COALESCE(last_login_at, '') AS last_login_at
         FROM admins ORDER BY admins.created_at, full_name"
    )->fetch_all(MYSQLI_ASSOC);
}

function loadEmployees(mysqli $conn): array {
    return $conn->query("SELECT * FROM employees ORDER BY employee_code")->fetch_all(MYSQLI_ASSOC);
}

function loadAttendance(mysqli $conn): array {
    return $conn->query(
        "SELECT a.attendance_date AS date, e.employee_code, e.full_name AS employee_name, e.department,
                a.status, a.check_in, a.check_out, a.notes, a.marked_by
         FROM attendance a JOIN employees e ON e.id = a.employee_id
         ORDER BY a.attendance_date DESC, e.employee_code"
    )->fetch_all(MYSQLI_ASSOC);
}

$admins = loadAdmins($conn);
$employees = loadEmployees($conn);
$attendanceRecords = loadAttendance($conn);

$departments = ['Engineering', 'Design', 'Operations', 'Human Resources', 'Finance', 'Sales'];
// Use the departments table once departments.sql has been imported
try {
    $departments = array_column($conn->query('SELECT name FROM departments ORDER BY name')->fetch_all(MYSQLI_ASSOC), 'name');
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
}
$shifts = ['09:00 – 18:00', '09:30 – 18:30', '13:00 – 22:00'];
?>
