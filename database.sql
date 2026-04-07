CREATE DATABASE IF NOT EXISTS leave_management;
USE leave_management;

-- Drop existing tables if they already exist
DROP TABLE IF EXISTS leaves;
DROP TABLE IF EXISTS users;

-- Create users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','employee') NOT NULL
);

-- Default accounts
INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin'),
('employee1', 'emp123', 'employee');

-- Create leaves table
CREATE TABLE leaves (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  leave_type VARCHAR(50),
  from_date DATE,
  to_date DATE,
  reason TEXT,
  status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
  FOREIGN KEY (user_id) REFERENCES users(id)
);