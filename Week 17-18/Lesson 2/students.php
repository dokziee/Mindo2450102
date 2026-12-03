<?php
require_once "db.php";

$pdo = getPDO();

$allowedSorts = [
    "student_id" => "student_id",
    "student_name" => "student_name",
    "year_level" => "year_level",
    "email" => "email"
];

$sort = $_GET["sort"] ?? "student_name";

if (!isset($allowedSorts[$sort])) {
    $sort = "student_name";
}

$orderBy = $allowedSorts[$sort];

$stmt = $pdo->query(
    "SELECT * FROM students ORDER BY $orderBy ASC"
);

$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h2>Student List</h2>

<a href="add-student.php">Add Student</a>

<table border="1" cellpadding="8">
    <tr>
        <th><a href="?sort=student_id">ID</a></th>
        <th><a href="?sort=student_name">Name</a></th>
        <th><a href="?sort=year_level">Year Level</a></th>
        <th><a href="?sort=email">Email</a></th>
    </tr>

    <?php if (count($students) === 0): ?>
        <tr>
            <td colspan="4">No students found.</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($students as $student): ?>
        <tr>
            <td><?= htmlspecialchars($student["student_id"]) ?></td>
            <td><?= htmlspecialchars($student["student_name"]) ?></td>
            <td><?= htmlspecialchars($student["year_level"]) ?></td>
            <td><?= htmlspecialchars($student["email"]) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>