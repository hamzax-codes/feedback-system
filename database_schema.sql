-- Database Schema for Secure Code-Based Student Feedback & Bug Reporting System

CREATE DATABASE IF NOT EXISTS feedback_db;
USE feedback_db;

-- Teachers Table
CREATE TABLE teachers (
    id INT(4) UNSIGNED PRIMARY KEY, -- 4-digit unique ID
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Courses Table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(255) NOT NULL,
    section_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Predefined Questions Table
CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    question_type ENUM('radio', 'text', 'multi-select') DEFAULT 'radio',
    is_predefined BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Feedbacks (Sessions) Table
CREATE TABLE feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT(4) UNSIGNED NOT NULL,
    course_id INT NOT NULL,
    feedback_code VARCHAR(6) UNIQUE NOT NULL, -- 6-digit code
    status ENUM('draft', 'live', 'closed') DEFAULT 'draft',
    start_time TIMESTAMP NULL,
    end_time TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Responses Table
CREATE TABLE responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    feedback_id INT NOT NULL,
    device_id VARCHAR(255) NOT NULL, -- Hashed fingerprint for duplicate check
    answers JSON NOT NULL, -- Stores all question responses
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (feedback_id) REFERENCES feedbacks(id) ON DELETE CASCADE
);

-- Bug Reports Table
CREATE TABLE bug_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('Student', 'Teacher') NOT NULL,
    module_name VARCHAR(255) NOT NULL,
    feedback_code VARCHAR(6) NULL,
    description TEXT NOT NULL,
    screenshot_path VARCHAR(255) NULL,
    status ENUM('New', 'In Progress', 'Resolved') DEFAULT 'New',
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Initial Data
INSERT INTO courses (course_name, section_name) VALUES ('Web Development', 'Section A'), ('Database Systems', 'Section B');
INSERT INTO questions (question_text, question_type) VALUES ('How clear was the lecture?', 'radio'), ('Rate the course material.', 'radio');
INSERT INTO teachers (id, name, email, password) VALUES (1234, 'Sample Teacher', 'teacher@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password
