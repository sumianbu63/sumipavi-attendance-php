-- Run ONCE on your existing database (keeps your data)
ALTER TABLE admins ADD COLUMN username VARCHAR(50) DEFAULT NULL UNIQUE AFTER id;
