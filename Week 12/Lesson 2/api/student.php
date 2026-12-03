
<?php
require_once "guard.php";

header("Content-Type: application/json");

$id = $_GET["id"] ?? "";

if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid student ID."]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT * FROM students1 WHERE id = ?"
);

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    http_response_code(404);
    echo json_encode(["error" => "Student not found."]);
    exit;
}

echo json_encode($student);
?>
