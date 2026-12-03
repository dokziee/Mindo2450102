<?php
$conn = new mysqli("localhost", "root", "", "wst_demo");

if ($conn->connect_error) {
    die("Database connection failed");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>