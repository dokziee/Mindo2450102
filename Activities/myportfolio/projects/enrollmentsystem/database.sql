CREATE DATABASE IF NOT EXISTS enrollment_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE enrollment_db;

DROP TABLE IF EXISTS enrollments;
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    semester VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO enrollments (student_number, student_name, course_name, semester, status) VALUES
('2026-001', 'Klem Cruz', 'Basic Web Development', '1st Semester 2026-2027', 'Enrolled'),
('2026-002', 'Sean Reyes', 'Database Management', '1st Semester 2026-2027', 'Enrolled'),
('2026-003', 'Rauf Riley', 'Computer Networking', '1st Semester 2026-2027', 'Dropped');
