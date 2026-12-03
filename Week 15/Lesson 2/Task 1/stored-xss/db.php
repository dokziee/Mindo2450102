<?php
$conn = new mysqli("localhost", "root", "", "xss_demo");

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>