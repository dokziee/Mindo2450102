<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;

    $stmt = $pdo->prepare(
        "DELETE FROM students WHERE student_id = ?"
    );

    $stmt->execute([$id]);
}

header("Location: students.php");
exit;