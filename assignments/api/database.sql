-- Student Assignment Tracker - MySQL 8.0 Database Schema
-- Compatible with Hostinger shared hosting

SET NAMES utf8mb4;
SET CHARACTER_SET_CLIENT = utf8mb4;
SET CHARACTER_SET_CONNECTION = utf8mb4;
SET CHARACTER_SET_RESULTS = utf8mb4;
SET COLLATION_CONNECTION = utf8mb4_unicode_ci;

-- Create Database (uncomment to auto-create)
-- CREATE DATABASE IF NOT EXISTS assignment_tracker DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE assignment_tracker;

-- ============================================
-- Users Table
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(36) NOT NULL PRIMARY KEY COMMENT 'UUID Primary Key',
    name VARCHAR(255) NOT NULL COMMENT 'User full name',
    email VARCHAR(255) NOT NULL UNIQUE COMMENT 'User email address',
    password_hash VARCHAR(255) NOT NULL COMMENT 'Hashed password (bcrypt)',
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student' COMMENT 'User role',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation time',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Record update time',
    
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='User accounts for students and admins';

-- ============================================
-- Assignments Table
-- ============================================
CREATE TABLE IF NOT EXISTS assignments (
    id VARCHAR(36) NOT NULL PRIMARY KEY COMMENT 'UUID Primary Key',
    title VARCHAR(255) NOT NULL COMMENT 'Assignment title',
    description LONGTEXT COMMENT 'Assignment description',
    deadline DATETIME NOT NULL COMMENT 'Assignment deadline',
    file_url VARCHAR(500) COMMENT 'URL to assignment file',
    created_by VARCHAR(36) NOT NULL COMMENT 'Teacher/Admin ID who created',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation time',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Record update time',
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_created_by (created_by),
    INDEX idx_deadline (deadline),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Assignments created by teachers/admins';

-- ============================================
-- Assignment-Students Junction Table
-- ============================================
CREATE TABLE IF NOT EXISTS assignment_students (
    id VARCHAR(36) NOT NULL PRIMARY KEY COMMENT 'UUID Primary Key',
    assignment_id VARCHAR(36) NOT NULL COMMENT 'Assignment ID',
    student_id VARCHAR(36) NOT NULL COMMENT 'Student ID',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation time',
    
    UNIQUE KEY unique_assignment_student (assignment_id, student_id),
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_assignment_id (assignment_id),
    INDEX idx_student_id (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Many-to-many relationship between assignments and students';

-- ============================================
-- Submissions Table
-- ============================================
CREATE TABLE IF NOT EXISTS submissions (
    id VARCHAR(36) NOT NULL PRIMARY KEY COMMENT 'UUID Primary Key',
    student_id VARCHAR(36) NOT NULL COMMENT 'Student ID',
    assignment_id VARCHAR(36) NOT NULL COMMENT 'Assignment ID',
    submitted_file_url VARCHAR(500) COMMENT 'URL to submitted file',
    student_comment LONGTEXT COMMENT 'Student comment on submission',
    status ENUM('Pending', 'Completed', 'Needs Correction', 'Overdue') DEFAULT 'Pending' COMMENT 'Submission status',
    submission_date DATETIME COMMENT 'When student submitted',
    admin_feedback LONGTEXT COMMENT 'Teacher/Admin feedback',
    reviewed_by VARCHAR(36) COMMENT 'ID of teacher who reviewed',
    reviewed_at DATETIME COMMENT 'When teacher reviewed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record creation time',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Record update time',
    
    UNIQUE KEY unique_student_assignment (student_id, assignment_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_student_id (student_id),
    INDEX idx_assignment_id (assignment_id),
    INDEX idx_status (status),
    INDEX idx_submission_date (submission_date),
    INDEX idx_reviewed_by (reviewed_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Student submissions for assignments';

-- ============================================
-- Create Default Admin User (Optional)
-- ============================================
-- Note: Change email and password before using in production!
-- Password: Admin@2810 (hashed with bcrypt, cost 10)
INSERT IGNORE INTO users (id, name, email, password_hash, role, created_at, updated_at) VALUES 
('12345678-1234-1234-1234-123456789012', 'Administrator', 'admin@prismadot.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36DRZlG2', 'admin', NOW(), NOW());

-- ============================================
-- Create Indexes for Performance
-- ============================================
ALTER TABLE assignments ADD INDEX IF NOT EXISTS idx_created_at_deadline (created_at, deadline);
ALTER TABLE submissions ADD INDEX IF NOT EXISTS idx_student_assignment (student_id, assignment_id);
ALTER TABLE submissions ADD INDEX IF NOT EXISTS idx_status_date (status, submission_date);
