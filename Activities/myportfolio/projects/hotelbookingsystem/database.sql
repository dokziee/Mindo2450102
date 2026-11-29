CREATE DATABASE IF NOT EXISTS hotel_booking_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_booking_db;

DROP TABLE IF EXISTS bookings;
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(100) NOT NULL,
    room_number VARCHAR(20) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO bookings (guest_name, room_number, check_in, check_out) VALUES
('Dats Dok', '101', '2026-11-10', '2026-11-12'),
('Sai Dak', '102', '2026-12-01', '2026-12-03'),
('Bohary Kutusan', '201', '2026-12-10', '2026-12-14');
