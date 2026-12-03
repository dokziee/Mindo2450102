
<?php

$conn = new PDO(
    "mysql:host=localhost;dbname=wst_demo;charset=utf8mb4",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]
);

$sql = "SELECT id, name FROM students1 ORDER BY id ASC";

$stmt = $conn->query($sql);

$students = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

foreach ($students as $id => $name) {
    echo "ID: " . htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8');
    echo " - ";
    echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    echo "<br>";
}

?>
