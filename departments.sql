-- Run once: adds the departments table (existing data is not touched)
CREATE TABLE IF NOT EXISTS departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL DEFAULT ''
);
INSERT IGNORE INTO departments (name, description) VALUES
  ('Engineering', 'Software development and testing'),
  ('Design', 'UI/UX and content design'),
  ('Operations', 'Daily operations and shifts'),
  ('Human Resources', 'Hiring and employee support'),
  ('Finance', 'Accounts and payroll'),
  ('Sales', 'Customers and sales');
