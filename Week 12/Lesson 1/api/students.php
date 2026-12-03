
<?php
header("Content-Type: application/json");

require_once "../db.php";

try {

    if ($_SERVER["REQUEST_METHOD"] === "GET") {

        $stmt = $conn->query("SELECT * FROM students1");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

    } elseif ($_SERVER["REQUEST_METHOD"] === "POST") {

        $data = json_decode(file_get_contents("php://input"), true);

        $name = trim($data["name"] ?? "");
        $email = trim($data["email"] ?? "");

        if ($name === "" || $email === "") {
            http_response_code(400);
            echo json_encode(["error" => "Name and email are required."]);
            exit;
        }

        $stmt = $conn->prepare(
            "INSERT INTO students1 (name, email) VALUES (?, ?)"
        );

        $stmt->execute([$name, $email]);

        http_response_code(201);

        echo json_encode([
            "id" => $conn->lastInsertId(),
            "name" => $name,
            "email" => $email
        ]);

    } else {
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed."]);
    }

} catch (PDOException $e) {

    if ($e->getCode() === "23000") {
        http_response_code(409);
        echo json_encode(["error" => "Email already exists or violates a database constraint."]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Database error."]);
    }
}
?>
