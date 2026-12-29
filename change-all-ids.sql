-- Changes admin, employee and attendance IDs to 1, 2, 3...
-- Run ONCE. Export (back up) the database first.

-- Admins (numbered in the order they were created)
ALTER TABLE admins ADD COLUMN new_id INT;
SET @n := 0;
UPDATE admins SET new_id = (@n := @n + 1) ORDER BY created_at, id;
ALTER TABLE admins
  DROP COLUMN id,
  CHANGE new_id id INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST;

-- Employees (numbered in employee code order)
CREATE TABLE employees_new LIKE employees;
ALTER TABLE employees_new MODIFY id INT NOT NULL AUTO_INCREMENT;
INSERT INTO employees_new (employee_code, full_name, email, phone, department, designation, shift, joining_date, status, remarks)
  SELECT employee_code, full_name, email, phone, department, designation, shift, joining_date, status, remarks
  FROM employees ORDER BY employee_code;

-- Attendance (stays linked to the same employee)
CREATE TABLE attendance_new (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('Present', 'Late', 'Leave', 'Absent') NOT NULL,
  check_in VARCHAR(10) DEFAULT '',
  check_out VARCHAR(10) DEFAULT '',
  notes VARCHAR(255) DEFAULT '',
  marked_by VARCHAR(100) DEFAULT '',
  UNIQUE KEY uq_emp_date (employee_id, attendance_date),
  FOREIGN KEY (employee_id) REFERENCES employees_new(id) ON DELETE CASCADE
);
INSERT INTO attendance_new (employee_id, attendance_date, status, check_in, check_out, notes, marked_by)
  SELECT n.id, a.attendance_date, a.status, a.check_in, a.check_out, a.notes, a.marked_by
  FROM attendance a
  JOIN employees o ON o.id = a.employee_id
  JOIN employees_new n ON n.employee_code = o.employee_code
  ORDER BY a.attendance_date, n.id;

-- Next new row continues from the last number
ALTER TABLE employees_new AUTO_INCREMENT = 1;
ALTER TABLE attendance_new AUTO_INCREMENT = 1;

DROP TABLE attendance, employees;
RENAME TABLE employees_new TO employees, attendance_new TO attendance;
