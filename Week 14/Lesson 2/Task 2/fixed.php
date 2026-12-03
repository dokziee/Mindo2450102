
<?php

$conn = new PDO(
    "mysql:host=localhost;dbname=wst_demo;charset=utf8mb4",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if ($page === false || $page === null || $page < 1) {
    $page = 1;
}

$limit = 10;
$offset = ($page - 1) * $limit;

$sql = "SELECT id, name, email
        FROM students1
        ORDER BY id ASC
        LIMIT :limit OFFSET :offset";

$stmt = $conn->prepare($sql);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$students = $stmt->fetchAll();

foreach ($students as $student) {
    echo htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8');
    echo " - ";
    echo htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8');
    echo "<br>";
}

?>
