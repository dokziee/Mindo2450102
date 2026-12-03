
<?php
header("Content-Type: application/json");

require_once "../db.php";

if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $stmt = $conn->query("SELECT * FROM students1");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($students);

} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $name = trim($data["name"] ?? "");

    if ($name === "") {
        http_response_code(400);
        echo json_encode(["error" => "Name is required."]);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO students1 (name, email) VALUES (:name, '')"
    );

    $stmt->execute(["name" => $name]);

    http_response_code(201);

    echo json_encode([
        "message" => "Student added successfully!",
        "id" => $conn->lastInsertId(),
        "name" => $name
    ]);

} else {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed."]);
}
?>
