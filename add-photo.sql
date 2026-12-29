-- Run once on an existing database
ALTER TABLE employees ADD COLUMN photo VARCHAR(100) DEFAULT NULL;
ALTER TABLE admins ADD COLUMN photo VARCHAR(100) DEFAULT NULL;
