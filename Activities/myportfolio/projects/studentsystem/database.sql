CREATE DATABASE IF NOT EXISTS student_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_db;

DROP TABLE IF EXISTS students;
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    year_level INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO students (student_number, full_name, email, course, year_level) VALUES
('2026-002', 'Men Dok', 'mendok@example.com', 'BS Information Technology', '1'),
('2026-003', 'Ku Ki', 'kuki@example.com', 'BS Computer Science', '2'),
('2026-004', 'Dok Dok', 'dokdok@example.com', 'BS Information Technology', '3');
