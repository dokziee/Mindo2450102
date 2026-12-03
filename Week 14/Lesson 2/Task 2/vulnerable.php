
<?php

$conn = new PDO(
    "mysql:host=localhost;dbname=wst_demo;charset=utf8mb4",
    "root",
    ""
);

$page = $_GET['page'] ?? 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM students1 LIMIT $limit OFFSET $offset";

$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($students as $student) {
    echo $student['name'] . " - " . $student['email'] . "<br>";
}

?>
