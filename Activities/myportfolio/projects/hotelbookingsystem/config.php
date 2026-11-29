<?php
$host = 'localhost';
$dbName = 'hotel_booking_db';
$username = 'root'; // Change this to the database username supplied by your instructor.
$password = '';     // Change this to the database password supplied by your instructor.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php and confirm the database exists.');
}
