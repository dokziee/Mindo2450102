CREATE DATABASE IF NOT EXISTS freshclone_db;

USE freshclone_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email) VALUES
('Naim Ampatua', 'naim@gmail.com'),
('Frank Lim', 'frank@gmail.com');