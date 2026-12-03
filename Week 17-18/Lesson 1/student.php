I <?php
require "db.php";

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare(
    "SELECT * FROM students WHERE student_id = ?"
);
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    die("404 - Student not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

<h2>Student Details</h2>

<p>ID: <?= htmlspecialchars($student['student_id']) ?></p>
<p>Name: <?= htmlspecialchars($student['student_name']) ?></p>
<p>Email: <?= htmlspecialchars($student['email']) ?></p>

<a href="students.php">Back</a>
<a href="edit-student.php?id=<?= $student['student_id'] ?>">Edit</a>

<form method="POST" action="delete-student.php">
    <input type="hidden" name="id"
           value="<?= htmlspecialchars($student['student_id']) ?>">
    <button type="submit">Delete Student</button>
</form>

</body>
</html>