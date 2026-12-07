CREATE DATABASE IF NOT EXISTS task_manager_db;
USE task_manager_db;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    priority ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'Medium',
    due_date DATE NOT NULL,
    status ENUM('Pending', 'In Progress', 'Completed') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample records for immediate testing of the READ page
INSERT INTO tasks (title, description, priority, due_date, status) VALUES
('Finish CCS112 Prelim Lab 1', 'Build the PHP and MySQL Task Manager with CREATE and READ features.', 'High', '2026-12-10', 'In Progress'),
('Review Database Normalization', 'Study 1NF, 2NF, and 3NF examples before the quiz.', 'Medium', '2026-12-12', 'Pending'),
('Push Project to GitHub', 'Create repository, upload source files, and add README documentation.', 'Low', '2026-12-15', 'Pending');