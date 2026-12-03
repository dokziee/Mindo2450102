<?php
header("Content-Type: application/json");

require_once "../db.php";

$id = $_GET["id"] ?? "";

$stmt = $conn->prepare("SELECT * FROM students1 WHERE id = ?");
$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    http_response_code(404);
    echo json_encode(["error" => "Student not found."]);
    exit;
}

echo json_encode($student);
?>